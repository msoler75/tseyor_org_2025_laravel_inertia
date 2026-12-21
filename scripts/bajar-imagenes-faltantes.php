<?php

/**
 * Bajar de producción (https://tseyor.org) las imágenes que faltan en este
 * almacenamiento local y colocarlas en la carpeta correcta de storage,
 * SIN tocar la base de datos.
 *
 * La traducción "/almacen/..." → ruta física la hace App\Pigmalion\StorageItem
 * (el mismo traductor que usa la app en producción), y la escritura pasa por el
 * disco 'public' (storage/app/public). Laravel solo se arranca para tener ese
 * traductor y el disco disponibles — no se escribe nada en la BD.
 *
 * Uso:
 *   php scripts/bajar-imagenes-faltantes.php <lista.txt> [--dry-run] [--base=URL] [--cafile=PEM]
 *   php scripts/bajar-imagenes-faltantes.php --from-log [--dry-run]
 *
 * La lista se normaliza (quita host/query/fragment, decodifica %XX). Las URLs
 * a producción se re-codifican por segmentos. Idempotente: lo que ya existe
 * localmente se omite.
 */

declare(strict_types=1);

error_reporting(E_ALL & ~E_DEPRECATED);

if (php_sapi_name() !== 'cli') {
    exit('Solo CLI' . PHP_EOL);
}

// Parseo manual de argv: getopt() de PHP se detiene ante el primer argumento
// posicional (clásico en Windows) y entonces --dry-run quedaría ignorado.
$flags = [];
$positional = [];
foreach ($_SERVER['argv'] as $i => $a) {
    if ($i === 0 || $a === '--') {
        continue;
    }
    if (str_starts_with($a, '--')) {
        $part = substr($a, 2);
        if (str_contains($part, '=')) {
            [$k, $v] = explode('=', $part, 2);
            $flags[$k] = $v;
        } else {
            $flags[$part] = true;
        }
    } else {
        $positional[] = $a;
    }
}
$opts = $flags; // compatibilidad con el resto del script

if (isset($flags['help']) || (count($positional) < 1 && empty($flags['from-log']))) {
    echo <<<USAGE
    Uso:
      php scripts/bajar-imagenes-faltantes.php <lista.txt> [--dry-run] [--base=URL] [--cafile=PEM]
      php scripts/bajar-imagenes-faltantes.php --from-log [--dry-run]

    <lista.txt>  : una ruta por línea, ej. "/almacen/medios/guias/aiumom.jpg"
                   (acepta URLs absolutas y queries — se normalizan)
    --from-log   : generar la lista desde storage/logs/404.log
    --dry-run    : solo verifica disponibilidad en producción (HEAD), no escribe
    --base=URL   : origen de producción (por defecto https://tseyor.org)
    --cafile=PEM : bundle de CA para curl (si no se configura, busca MAMP/storage)

    USAGE;
    exit(0);
}

$root = dirname(__DIR__);

// ---------- Arrancar Laravel (lectura: traductor + disco) ----------
require $root . '/vendor/autoload.php';

$app = require $root . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Pigmalion\StorageItem;
use Illuminate\Support\Facades\Storage;

$base = rtrim($opts['base'] ?? 'https://tseyor.org', '/');
$dry  = isset($opts['dry-run']);

// ---------- CA bundle para curl (MAMP no trae php.ini configurado) ----------
$cafile = $opts['cafile'] ?? getenv('SSL_CERT_FILE');
if (! $cafile || ! is_file($cafile)) {
    foreach ([
        'C:\MAMP\bin\apache\bin\cacert.pem',
        $root . '/storage/cacert.pem',
    ] as $cand) {
        if (is_file($cand)) {
            $cafile = $cand;
            break;
        }
    }
}

/**
 * Normaliza una línea a "/almacen/..." canónico (o null si no aplica).
 * La decodificación final la hace StorageItem, así que aquí solo limpiamos.
 */
function normalize(string $u): ?string
{
    $u = trim($u);
    if ($u === '') {
        return null;
    }
    $u = preg_replace('/^\xEF\xBB\xBF/', '', $u);   // BOM de listas UTF-8
    $u = preg_replace('/[?#].*$/', '', $u);          // query + fragment
    $u = preg_replace('#^https?://[^/]+#', '', $u);  // host
    if (! preg_match('#^/almacen/[A-Za-z0-9]#', $u)) {
        return null;
    }

    return $u;
}

/**
 * URL de producción a partir de la ubicación relativa: cada segmento codificado.
 */
function prodUrl(string $base, string $relative): string
{
    $segs = array_map('rawurlencode', explode('/', trim($relative, '/')));

    return $base . '/almacen/' . implode('/', $segs);
}

/**
 * Petición curl.
 */
function fetch(string $url, bool $headOnly, ?string $cafile): array
{
    $ch = curl_init($url);
    $conf = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS      => 5,
        CURLOPT_TIMEOUT        => 60,
        CURLOPT_CONNECTTIMEOUT => 15,
        CURLOPT_USERAGENT      => 'tseyor-sync/1.0',
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_NOBODY         => $headOnly,
        CURLOPT_ENCODING       => '',
    ];
    if ($cafile) {
        $conf[CURLOPT_CAINFO] = $cafile;
    }
    curl_setopt_array($ch, $conf);
    $body = curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    $ct   = (string) curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
    $err  = (string) curl_error($ch);
    curl_close($ch);

    return ['code' => $code, 'ct' => $ct, 'body' => $body === false ? '' : $body, 'err' => $err];
}

// ---------- 1. Lista de candidatos ----------
$candidates = [];

if (isset($opts['from-log'])) {
    $log = $root . '/storage/logs/404.log';
    if (! is_file($log)) {
        exit("No existe $log" . PHP_EOL);
    }
    foreach (file($log, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        if (preg_match('#debug\.INFO:\s*(\S+)#', $line, $m)
            && preg_match('#/almacen/[^\s]*\.(?:jpe?g|png|webp|gif)$#i', $m[1])) {
            $c = normalize($m[1]);
            if ($c) {
                $candidates[$c] = true;
            }
        }
    }
    echo '[lista] desde 404.log: ' . count($candidates) . ' imagenes unicas' . PHP_EOL;
} else {
    $listFile = $positional[0] ?? null;
    if (! $listFile || ! is_file($listFile)) {
        exit("No existe la lista: " . ($listFile ?? '(sin argumento)') . PHP_EOL . "Uso: --help" . PHP_EOL);
    }
    foreach (file($listFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $c = normalize($line);
        if ($c) {
            $candidates[$c] = true;
        }
    }
    echo '[lista] desde archivo: ' . count($candidates) . ' rutas unicas' . PHP_EOL;
}

if ($candidates === []) {
    exit('No hay nada que procesar.' . PHP_EOL);
}

if (! $cafile || ! is_file($cafile)) {
    echo "AVISO: no se encontró CA bundle para curl ( SSL puede fallar ). Pas --cafile." . PHP_EOL;
} else {
    echo '[ssl] CA bundle: ' . $cafile . PHP_EOL;
}

// ---------- 2. Proceso ----------
$ok = $skip = $fail = 0;
$fails = [];
$n = 0;
$totalBytes = 0;
$total = count($candidates);

foreach (array_keys($candidates) as $canon) {
    $n++;

    // StorageItem traduce /almacen/X → disco + ruta relativa + ruta física
    $sti = new StorageItem($canon);
    $relative = $sti->relativeLocation;   // ej. medios/guias/aiumom.jpg
    $local = $sti->path;                  // ej. D:\...\storage\app\public\medios\...

    if ($sti->exists()) {
        $skip++;
        continue;
    }

    $url = prodUrl($base, $relative);
    $res = fetch($url, $dry, $cafile);

    if ($dry) {
        if ($res['code'] === 200 && stripos($res['ct'], 'image') !== false) {
            $ok++;
            printf("[%d/%d] BAJABLE  %s\n", $n, $total, $canon);
        } else {
            $fail++;
            $reason = $res['err'] !== '' ? $res['err'] : 'HTTP ' . $res['code'] . ' ' . $res['ct'];
            $fails[] = "$canon  <-  $reason";
            printf("[%d/%d] PROD-NO  %s (%s)\n", $n, $total, $canon, $reason);
        }
        continue;
    }

    if ($res['code'] !== 200) {
        $fail++;
        $reason = $res['err'] !== '' ? $res['err'] : 'HTTP ' . $res['code'];
        $fails[] = "$canon  <-  $reason";
        printf("[%d/%d] FALLO    %s (%s)\n", $n, $total, $canon, $reason);
        continue;
    }

    $body = $res['body'];
    $len  = strlen($body);
    if ($len === 0 || $body[0] === '<' || stripos($res['ct'], 'image') === false) {
        $fail++;
        $fails[] = "$canon  <-  respuesta no-imagen (ct={$res['ct']}, bytes=$len)";
        printf("[%d/%d] INVALIDO %s (ct=%s bytes=%d)\n", $n, $total, $canon, $res['ct'], $len);
        continue;
    }

    // Escritura por el disco 'public' (crea directorios; mismo sitio donde
    // la app espera leer, sin tocar la BD)
    try {
        Storage::disk('public')->put($relative, $body);
    } catch (Throwable $e) {
        $fail++;
        $fails[] = "$canon  <-  write error: " . $e->getMessage();
        printf("[%d/%d] WRITE-ERR %s\n", $n, $total, $canon);
        continue;
    }

    $ok++;
    $totalBytes += $len;
    printf("[%d/%d] OK       %s  (%s bytes)\n", $n, $total, $canon, number_format($len));
}

// ---------- 3. Resumen ----------
$summary = PHP_EOL
    . '=== RESUMEN ' . date('Y-m-d H:i:s') . ' ===' . PHP_EOL
    . 'Origen producción : ' . $base . PHP_EOL
    . 'Destino           : disco public (storage/app/public) via StorageItem' . PHP_EOL
    . 'Modo              : ' . ($dry ? 'DRY-RUN (verificacion HEAD)' : 'DESCARGA REAL') . PHP_EOL
    . 'Candidatos        : ' . $total . PHP_EOL
    . 'Descargados/OK    : ' . $ok . PHP_EOL
    . 'Ya existian (skip): ' . $skip . PHP_EOL
    . 'Fracasos          : ' . $fail . PHP_EOL
    . ($dry ? '' : 'Bytes bajados     : ' . number_format($totalBytes) . PHP_EOL);

echo $summary;

if ($fails !== []) {
    echo '--- DETALLE FALLOS ---' . PHP_EOL;
    foreach ($fails as $f) {
        echo $f . PHP_EOL;
    }
}

$logFile = $root . '/storage/logs/bajada-imagenes-' . date('Y-m-d') . '.log';
file_put_contents($logFile, $summary . implode(PHP_EOL, $fails) . PHP_EOL, FILE_APPEND);
echo 'Log: ' . $logFile . PHP_EOL;

exit($fail === 0 ? 0 : 1);
