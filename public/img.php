<?php

/**
 * Resize de imágenes SIN Laravel.
 *
 * Entrada liviana para las imágenes con parámetros (?w=, ?h=, ?q=…): solo
 * composer autoload (Intervention) + el núcleo compartido ImagenResize.
 * Sin framework, SIN SESIÓN, sin cookies — cada imagen deja de costar
 * 1 query MySQL + el boot completo de Laravel.
 *
 * Enrutado:
 *   - Apache (DreamHost): public/.htaccess reescribe imágenes con query →
 *     /img.php?__ruta=%{REQUEST_URI} + QSA
 *   - Caddy (espejo): scripts/caddy-img-route.sh →
 *     /img.php?__ruta={http.request.uri.path}&{query}
 *
 * Seguridad: whitelist de ruta (/almacen/ + extensión de imagen), realpath
 * confinado (sin ../), parámetros normalizados con topes, solo GET/HEAD.
 */

declare(strict_types=1);

use App\Support\ImagenResize;

// Intervention + PSR-4 (App\Support) sin cargar Laravel
require __DIR__.'/../vendor/autoload.php';

// Default: NO cacheable. Caddy estampa max-age=90d a TODA respuesta
// /almacen/* sin mirar el status — sin esto, un404 de imagen que aun no
// se ha subido se quedaba guardado en el navegador90 dias (sobrevivia a
// Ctrl+R; solo lo saltaba "inhabilitar cache"). En el exito se sustituye
// por max-age largo mas abajo (header() reemplaza por nombre).
header('Cache-Control: no-store');

if (! in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true)) {
    http_response_code(405);
    exit;
}

// La ruta original viaja en __ruta (rewrite; PHP ya la decodificó al parsear
// la query) o se extrae de REQUEST_URI (cruda → decodificar aquí)
$ruta = $_GET['__ruta'] ?? null;
if (! is_string($ruta) || $ruta === '') {
    $ruta = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '');
}

// Whitelist: solo /almacen/ con extensión de imagen
if (! preg_match('~^/almacen/[^?#]+\.(jpe?g|png|webp)$~i', $ruta)) {
    http_response_code(404);
    exit;
}

$public = realpath(__DIR__);
$full = realpath($public.$ruta);
$base = realpath($public.'/almacen');
if ($full === false || $base === false
    || ! str_starts_with($full, $base.DIRECTORY_SEPARATOR)
    || ! is_file($full)) {
    http_response_code(404);
    exit;
}

$cacheDir = __DIR__.'/../storage/framework/image_cache';
$variante = ImagenResize::variante($full, $_GET, $cacheDir);

if ($variante === null) {
    http_response_code(404);
    exit;
}

// Revalidación barata tras expirar el max-age
$lastModified = filemtime($variante['path']);
header('Last-Modified: '.gmdate('D, d M Y H:i:s', $lastModified).' GMT');
// Éxito (200/304): sustituye el no-store inicial por cache largo
header('Cache-Control: public, max-age=7776000');
if (isset($_SERVER['HTTP_IF_MODIFIED_SINCE'])) {
    $ims = strtotime($_SERVER['HTTP_IF_MODIFIED_SINCE']);
    if ($ims !== false && $ims >= $lastModified) {
        http_response_code(304);
        exit;
    }
}

header('Content-Type: '.$variante['mime']);
// La URL lleva los parámetros → única por variante → cache largo seguro.
// Nunca Set-Cookie: aquí no hay sesión (ese es el objetivo del script).
header('Cache-Control: public, max-age=7776000');
header('X-Content-Type-Options: nosniff');
header('Content-Length: '.(string) filesize($variante['path']));

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'HEAD') {
    exit;
}

readfile($variante['path']);
exit;
