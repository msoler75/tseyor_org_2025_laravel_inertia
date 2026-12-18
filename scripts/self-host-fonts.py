#!/usr/bin/env python3
"""Auto-hospeda las fuentes de Google Fonts y Bunny Fonts.

Descarga los woff2 (subsets latin/latin-ext) a public/fonts/ y genera
resources/css/fonts.css con @font-face locales (font-display: swap).

Las hojas de estilo de terceros se eliminan de app.blade.php: la portada
no debe bloquear el primer pintado en CDNs externos.

Uso: python3 scripts/self-host-fonts.py
"""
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
        "&family=Montserrat:wght@300;700;800"
        "&family=Lora:ital,wght@1,600&display=swap",
    ),
    (
        "bunny",
        "https://fonts.bunny.net/css2?family=Figtree:wght@400;800&display=swap",
    ),
]

FONTS_DIR = pathlib.Path("public/fonts")
OUT_CSS = pathlib.Path("resources/css/fonts.css")
SUBSETS = ("latin", "latin-ext")


def fetch(url: str, binary: bool = False):
    req = urllib.request.Request(url, headers={"User-Agent": UA})
    with urllib.request.urlopen(req, timeout=60) as resp:
        data = resp.read()
    return data if binary else data.decode("utf-8")


def main() -> None:
    FONTS_DIR.mkdir(parents=True, exist_ok=True)
    out = ["/* Generado por scripts/self-host-fonts.py — no editar a mano. */"]
    faces = 0
    downloaded = 0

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
            filename = f"{source}-{remote.split('/')[-1]}"
            dest = FONTS_DIR / filename
            if not dest.exists():
                payload = fetch(remote, binary=True)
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

    OUT_CSS.write_text("\n\n".join(out) + "\n", encoding="utf-8")
    print(f"{faces} @font-face escritos en {OUT_CSS} (+{downloaded // 1024} KB nuevos)")


if __name__ == "__main__":
    main()
