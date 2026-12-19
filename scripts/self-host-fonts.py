#!/usr/bin/env python3
"""Auto-hospeda las fuentes de Google Fonts y Bunny Fonts.

Descarga los woff2 (subsets latin/latin-ext) a public/fonts/ y genera
resources/css/fonts.css con @font-face locales (font-display: swap) +
caras de RESERVA con métricas calculadas (size-adjust/ascent-override...)
para que el swap de fuente no mueva el layout (CLS).

Las hojas de estilo de terceros se eliminan de app.blade.php: la portada
no debe bloquear el primer pintado en CDNs externos.

Uso:
    python3 -m venv .venv-fonts
    .venv-fonts/bin/pip install fonttools brotli
    .venv-fonts/bin/python scripts/self-host-fonts.py

(sin fontTools se descargan las fuentes pero se avisa y se omiten los overrides)
"""
import hashlib
import pathlib
import re
import urllib.request

UA = (
    "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 "
    "(KHTML, like Gecko) Chrome/120.0 Safari/537.36"
)

# Mantener en sincronía con las familias/pesos usadas en resources/css/app.css
SOURCES = [
    (
        "google",
        "https://fonts.googleapis.com/css2"
        "?family=Plus+Jakarta+Sans:wght@400;500;600;700;800"
        "&family=Hanken+Grotesk:wght@300;400;500;600;700"
        "&family=Montserrat:wght@300;700;800&display=swap",
    ),
    (
        "bunny",
        "https://fonts.bunny.net/css2?family=Figtree:wght@400;800&display=swap",
    ),
]

FONTS_DIR = pathlib.Path("public/fonts")
OUT_CSS = pathlib.Path("resources/css/fonts.css")
SUBSETS = ("latin", "latin-ext")

# Lora salió del stack (decisión 2026-12-18): el hero usa serif del sistema
# (Georgia), que no genera swap ni CLS. Las sans sí necesitan reserva métrica.

# Referencia de métricas = Nimbus Sans (clon Helvetica/Arial, instalado en el box;
# las máquinas de usuario resuelven local('Arial')/'Helvetica' con las mismas métricas)
FALLBACK_REF = {
    400: "/usr/share/fonts/opentype/urw-base35/NimbusSans-Regular.otf",
    700: "/usr/share/fonts/opentype/urw-base35/NimbusSans-Bold.otf",
}
FALLBACK_FAMILIES = ("Hanken Grotesk", "Plus Jakarta Sans", "Montserrat", "Figtree")


def fetch(url: str, binary: bool = False):
    req = urllib.request.Request(url, headers={"User-Agent": UA})
    with urllib.request.urlopen(req, timeout=60) as resp:
        data = resp.read()
    return data if binary else data.decode("utf-8")


def _avg_width(font) -> float:
    """Ancho promedio (en ems) de letras comunes — para size-adjust."""
    upem = font["head"].unitsPerEm
    cmap = font.getBestCmap()
    hmtx = font["hmtx"]
    total = count = 0
    for ch in "abcdefghijklmnopqrstuvwxyz ":
        gname = cmap.get(ord(ch))
        if gname:
            total += hmtx[gname][0]
            count += 1
    return (total / count / upem) if count else 0.5


def _fallback_face(family: str, weight: int, woff2: pathlib.Path) -> str | None:
    """Cara de reserva con las métricas de la webfont contra Arial/Helvetica.

    El navegador pinta con local('Arial') ya reservando el espacio final:
    cuando llega la webfont, el swap no mueve nada (CLS → 0 por fuentes).
    """
    try:
        from fontTools.ttLib import TTFont
        from fontTools.varLib.instancer import instantiateVariableFont
    except ImportError:
        return None
    ref = pathlib.Path(FALLBACK_REF[weight])
    if not ref.exists():
        return None
    web = TTFont(str(woff2))
    if "fvar" in web:
        instantiateVariableFont(web, {"wght": weight}, inplace=True)
    fb = TTFont(str(ref))
    upem = web["head"].unitsPerEm
    hhea = web["hhea"]
    size_adjust = _avg_width(web) / _avg_width(fb) * 100
    return (
        f"/* reserva métrica — generado por scripts/self-host-fonts.py */\n"
        f"@font-face {{\n"
        f"  font-family: '{family} Fallback';\n"
        f"  font-style: normal;\n"
        f"  font-weight: {weight};\n"
        f"  font-display: swap;\n"
        f"  src: local('Arial'), local('Helvetica'), local('Liberation Sans'), local('Nimbus Sans');\n"
        f"  size-adjust: {size_adjust:.2f}%;\n"
        f"  ascent-override: {hhea.ascender / upem * 100:.2f}%;\n"
        f"  descent-override: {abs(hhea.descender) / upem * 100:.2f}%;\n"
        f"  line-gap-override: {hhea.lineGap / upem * 100:.2f}%;\n"
        f"}}"
    )


def main() -> None:
    FONTS_DIR.mkdir(parents=True, exist_ok=True)
    out = ["/* Generado por scripts/self-host-fonts.py — no editar a mano. */"]
    faces = 0
    downloaded = 0
    latin_files: dict[str, pathlib.Path] = {}

    for source, url in SOURCES:
        css = fetch(url)
        blocks = re.findall(r"(/\*\s*([a-z-]+)\s*\*/\s*@font-face\s*\{[^}]+\})", css)
        for block, subset in blocks:
            if subset not in SUBSETS:
                continue
            match = re.search(r"url\((https://[^)]+\.woff2)\)", block)
            if not match:
                continue
            remote = match.group(1)
            payload = fetch(remote, binary=True)
            # bunny: nombre con hash de contenido → seguro con Cache-Control
            # immutable de1 año (si Figtree cambia, cambia el nombre y no
            # queda servido el archivo viejo desde la caché). Google ya
            # sirve nombres con hash en gstatic.
            if source == "bunny":
                digest = hashlib.sha1(payload).hexdigest()[:8]
                stem = remote.split("/")[-1].removesuffix(".woff2")
                filename = f"{source}-{stem}-{digest}.woff2"
            else:
                filename = f"{source}-{remote.split('/')[-1]}"
            dest = FONTS_DIR / filename
            if not dest.exists():
                dest.write_bytes(payload)
                downloaded += len(payload)
            local_block = block.replace(
                match.group(0), f"url('/fonts/{filename}')"
            )
            # Normalizar a swap: FOUT predecible en vez de bloqueo/fallback
            if "font-display:" in local_block:
                local_block = re.sub(
                    r"font-display:\s*[a-z]+;", "font-display: swap;", local_block
                )
            else:
                local_block = local_block.replace(
                    "@font-face {", "@font-face {\n    font-display: swap;"
                )
            out.append(local_block)
            faces += 1
            # Recordar el woff2 latin (fuentes variables: un archivo por familia)
            if subset == "latin" and "font-style: normal" in local_block:
                fam = re.search(r"font-family:\s*'([^']+)'", local_block)
                if fam:
                    latin_files.setdefault(fam.group(1), dest)

    # Reservas métricas: el swap de fuente no debe mover el layout (CLS)
    fb_faces = 0
    for family in FALLBACK_FAMILIES:
        src = latin_files.get(family)
        if not src:
            continue
        for weight in (400, 700):
            block = _fallback_face(family, weight, src)
            if block:
                out.append(block)
                fb_faces += 1
    if fb_faces == 0:
        print("AVISO: sin fontTools/Nimbus — no se generaron reservas métricas")

    OUT_CSS.write_text("\n\n".join(out) + "\n", encoding="utf-8")
    print(
        f"{faces} @font-face + {fb_faces} reservas métricas en {OUT_CSS} "
        f"(+{downloaded // 1024} KB nuevos)"
    )


if __name__ == "__main__":
    main()
