<#
.SYNOPSIS
    Empaqueta las imágenes (y el audio) que faltan en el server para subirlas.
    Ejecutar desde la CARPETA BASE del proyecto (donde está este script y
    missing-images.txt). Los archivos se buscan en .\storage (o -SourceDir).

.USAGE
    #1) Pon los archivos faltantes dentro de storage\ (con la estructura
    #    almacen\medios\... o con cualquier estructura — se busca por nombre)
    #2) Desde la carpeta base del proyecto:
    .\zip-missing-images.ps1
    #3) Sube faltantes-para-subir.zip y pásame la URL

.NOTES
    - Imágenes jpg/png: se redimensionan a máximo1920x1080 (si ya caben, se
      copian byte a byte). Orientación EXIF corregida.
    - gif/webp/avif/svg/mp3/mp4: se copian tal cual (sin redimensionar).
    - No encontrados: se listan en faltantes-no-encontrados.txt.
#>
param(
    [string]$ListPath = (Join-Path $PSScriptRoot 'missing-images.txt'),
    [string]$SourceDir = (Join-Path (Get-Location) 'storage'),
    [string]$OutZip = (Join-Path (Get-Location) 'faltantes-para-subir.zip'),
    [int]$MaxWidth = 1920,
    [int]$MaxHeight = 1080,
    [int]$JpegQuality = 85
)

$ErrorActionPreference = 'Stop'
Add-Type -AssemblyName System.Drawing

if (-not (Test-Path $ListPath)) { throw "No existe la lista: $ListPath (ejecuta desde la carpeta base del proyecto)" }
if (-not (Test-Path $SourceDir)) { throw "No existe la carpeta de origen: $SourceDir (crea storage\ y pon ahi los archivos)" }
$srcRoot = (Resolve-Path $SourceDir).Path

$entries = Get-Content $ListPath |
    Where-Object { $_ -and -not $_.Trim().StartsWith('#') } |
    ForEach-Object { $_.Trim().TrimStart('/', '\') } | Sort-Object -Unique
Write-Host "Archivos en la lista: $($entries.Count)" -ForegroundColor Cyan
Write-Host "Buscando en: $srcRoot" -ForegroundColor Cyan

# Índice por nombre (minúsculas) — primer hallazgo gana (búsqueda de respaldo)
Write-Host "Indexando archivos (una pasada)..."
$index = @{}
Get-ChildItem -Path $srcRoot -Recurse -File -ErrorAction SilentlyContinue | ForEach-Object {
    $k = $_.Name.ToLowerInvariant()
    if (-not $index.ContainsKey($k)) { $index[$k] = $_.FullName }
}

function Get-ExifOrientation([System.Drawing.Image]$img) {
    try { $p = $img.GetPropertyItem(274); if ($p -and $p.Value -and $p.Value.Length -ge 1) { return [int]$p.Value[0] } } catch { }
    return 1
}
function Invoke-Orientation([System.Drawing.Image]$img, [int]$o) {
    switch ($o) {
        2 { $img.RotateFlip([System.Drawing.RotateFlipType]::RotateNoneFlipX) }
        3 { $img.RotateFlip([System.Drawing.RotateFlipType]::Rotate180FlipNone) }
        4 { $img.RotateFlip([System.Drawing.RotateFlipType]::RotateNoneFlipY) }
        5 { $img.RotateFlip([System.Drawing.RotateFlipType]::Rotate90FlipX) }
        6 { $img.RotateFlip([System.Drawing.RotateFlipType]::Rotate90FlipNone) }
        7 { $img.RotateFlip([System.Drawing.RotateFlipType]::Rotate270FlipX) }
        8 { $img.RotateFlip([System.Drawing.RotateFlipType]::Rotate270FlipNone) }
    }
}
function Save-Jpeg([System.Drawing.Bitmap]$bmp, [string]$dst, [int]$quality) {
    $codec = [System.Drawing.Imaging.ImageCodecInfo]::GetImageEncoders() | Where-Object { $_.MimeType -eq 'image/jpeg' } | Select-Object -First 1
    $ep = New-Object System.Drawing.Imaging.EncoderParameters(1)
    $ep.Param[0] = New-Object System.Drawing.Imaging.EncoderParameter([System.Drawing.Imaging.Encoder]::Quality, [long]$quality)
    $bmp.Save($dst, $codec, $ep); $ep.Dispose()
}

# Procesa origen -> destino. Redimensiona solo jpg/png/bmp; el resto, copia.
function Convert-Image([string]$src, [string]$dst) {
    $ext = [IO.Path]::GetExtension($src).ToLowerInvariant()
    $redimensionables = @('.jpg', '.jpeg', '.png', '.bmp')
    if ($ext -notin $redimensionables) {
        Copy-Item $src $dst -Force
        return 'copiado (sin redimensionar)'
    }
    $img = $null
    try { $img = [System.Drawing.Image]::FromFile($src) }
    catch { Copy-Item $src $dst -Force; return 'copiado (no decodificable)' }
    try {
        $o = Get-ExifOrientation $img
        if ($o -gt 1) { Invoke-Orientation $img $o }
        $scale = [Math]::Min($MaxWidth / $img.Width, $MaxHeight / $img.Height)
        if ($scale -ge 1) {
            if ($o -gt 1) { $img.Save($dst, $img.RawFormat) } else { Copy-Item $src $dst -Force }
            return "original ($($img.Width)x$($img.Height))"
        }
        $w = [Math]::Max(1, [int][Math]::Round($img.Width * $scale))
        $h = [Math]::Max(1, [int][Math]::Round($img.Height * $scale))
        $bmp = New-Object System.Drawing.Bitmap($w, $h)
        try {
            $g = [System.Drawing.Graphics]::FromImage($bmp)
            $g.InterpolationMode = [System.Drawing.Drawing2D.InterpolationMode]::HighQualityBicubic
            $g.SmoothingMode = [System.Drawing.Drawing2D.SmoothingMode]::HighQuality
            $g.PixelOffsetMode = [System.Drawing.Drawing2D.PixelOffsetMode]::HighQuality
            $g.Clear([System.Drawing.Color]::Transparent)
            $g.DrawImage($img, 0, 0, $w, $h); $g.Dispose()
            switch ($ext) {
                { $_ -in '.jpg', '.jpeg' } { Save-Jpeg $bmp $dst $JpegQuality }
                '.png' { $bmp.Save($dst, [System.Drawing.Imaging.ImageFormat]::Png) }
                default { $bmp.Save($dst, [System.Drawing.Imaging.ImageFormat]::Bmp) }
            }
        } finally { $bmp.Dispose() }
        return "redimensionado $($img.Width)x$($img.Height) -> ${w}x${h}"
    } finally { $img.Dispose() }
}

# ---------- proceso ----------
$work = Join-Path $env:TEMP ('tseyor-faltantes-' + [guid]::NewGuid().ToString('N'))
New-Item -ItemType Directory -Path $work -Force | Out-Null

$found = New-Object System.Collections.Generic.List[string]]
$notFound = New-Object System.Collections.Generic.List[string]]
$resized = 0; $original = 0; $copied = 0

$n = 0
foreach ($rel in $entries) {
    $n++
    if ($n % 75 -eq 0) { Write-Host "  ...$n/$($entries.Count)" }

    # 1) rutas exactas posibles bajo el origen
    $candidates = @(
        (Join-Path $srcRoot ($rel -replace '/', '\')),
        (Join-Path $srcRoot ("app\public\" + ($rel -replace '/', '\'))),
        (Join-Path $srcRoot ("public\" + ($rel -replace '/', '\')))
    )
    # sin prefijo almacen\ (layout storage/app/public/medios/...)
    $sinAlmacen = $rel -replace '^almacen/', ''
    if ($sinAlmacen -ne $rel) {
        $candidates += (Join-Path $srcRoot ($sinAlmacen -replace '/', '\'))
        $candidates += (Join-Path $srcRoot ("app\public\" + ($sinAlmacen -replace '/', '\')))
    }
    $srcFile = $null
    foreach ($c in $candidates) { if (Test-Path -LiteralPath $c -PathType Leaf) { $srcFile = $c; break } }

    if (-not $srcFile) {
        # 2) respaldo: nombre de archivo único en todo el árbol
        $leaf = Split-Path $rel -Leaf
        $hits = @(Get-ChildItem -Path $srcRoot -Recurse -File -Filter $leaf -ErrorAction SilentlyContinue)
        if ($hits.Count -eq 1) { $srcFile = $hits[0].FullName }
        elseif ($hits.Count -gt 1) { $notFound.Add("$rel  (nombre repetido x$($hits.Count): colócalo con su ruta exacta)"); continue }
    }
    if (-not $srcFile) { $notFound.Add($rel); continue }

    $dst = Join-Path $work ($rel -replace '/', '\')
    New-Item -ItemType Directory -Path (Split-Path $dst) -Force | Out-Null
    $label = Convert-Image $srcFile $dst
    $found.Add($rel)
    if ($label -like 'redimensionado*') { $resized++ }
    elseif ($label -like 'original*') { $original++ }
    else { $copied++ }
}

if ($found.Count -eq 0) {
    Write-Host "`nNo se encontró NADA. Revisa que los archivos estén en: $srcRoot" -ForegroundColor Yellow
} else {
    if (Test-Path $OutZip) { Remove-Item $OutZip -Force }
    Compress-Archive -Path (Join-Path $work '*') -DestinationPath $OutZip -CompressionLevel Optimal
    $z = Get-Item $OutZip
    Write-Host "`nZIP listo: $($z.FullName)  ($([math]::Round($z.Length/1MB,1)) MB)" -ForegroundColor Green
    Write-Host "Estructura dentro del zip: almacen\medios\... (se extrae en public\)" -ForegroundColor Green
}

if ($notFound.Count -gt 0) {
    $nfPath = Join-Path (Get-Location) 'faltantes-no-encontrados.txt'
    $notFound | Set-Content -Path $nfPath -Encoding UTF8
    Write-Host "No encontrados: $($notFound.Count) -> $nfPath" -ForegroundColor Yellow
}

Write-Host "`n--- Resumen ---"
Write-Host "Encontrados : $($found.Count) / $($entries.Count)"
Write-Host "Redimension : $resized"
Write-Host "Ya cabian   : $original"
Write-Host "Copiados    : $copied (no jpg/png o sin cambios)"
