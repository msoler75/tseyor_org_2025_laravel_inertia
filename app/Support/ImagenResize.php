<?php

namespace App\Support;

use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

/**
 * Núcleo de resize de imágenes SIN dependencias de Laravel.
 *
 * Lo comparten:
 *  - public/img.php           → entrada standalone (sin framework, sin cookies)
 *  - ImagenesController       → ruta Laravel (compatibilidad)
 *
 * MISMA transformación y MISMA clave de cache en ambas rutas → las variantes
 * son byte-a-byte idénticas y se reutilizan entre sí.
 *
 * Única dependencia: intervention/image v3 (vía composer autoload).
 */
final class ImagenResize
{
    /**
     * Normaliza y sanitiza los parámetros de imagen.
     * Solo claves conocidas, topes razonables (anti abuso de memoria) y
     * valores saneados. La clave de cache se construye con ESTA versión
     * (no con los parámetros crudos) para cortar el cache-busting con
     * parámetros basura (?w=700&x=1 vs ?w=700).
     */
    public static function normalizarParams(array $params): array
    {
        $out = [];

        // Dimensiones: enteros >0, topados (el mayor origen del sitio mide3242px)
        foreach (['w', 'h', 'mw', 'mh'] as $key) {
            if (! isset($params[$key])) {
                continue;
            }
            $value = $params[$key];
            if ($value === 'auto' || $value === '' || ! is_numeric($value)) {
                continue; // "auto" e inválidos → null (como el validador original)
            }
            if ((int) $value > 0) {
                $out[$key] = min((int) $value, 4096);
            }
        }

        if (isset($params['sharp']) && is_numeric($params['sharp'])) {
            $out['sharp'] = max(0, min(100, (int) $params['sharp']));
        }

        if (isset($params['q']) && is_numeric($params['q'])) {
            $out['q'] = max(1, min(100, (int) $params['q']));
        }

        if (isset($params['fmt']) && in_array(strtolower((string) $params['fmt']), ['webp', 'png', 'jpg', 'jpeg'], true)) {
            $out['fmt'] = strtolower((string) $params['fmt']);
        }

        // Flags de recorte (presencia = activo, como array_key_exists original)
        foreach (['cover', 'crop', 'contain'] as $flag) {
            if (array_key_exists($flag, $params)) {
                $out[$flag] = true;
            }
        }

        return $out;
    }

    /**
     * Devuelve la variante (cacheada o recién generada) o null si la fuente no existe.
     *
     * @param  string  $imageFullPath  Ruta ABSOLUTA del original (resuelta por el llamador:
     *                                  StorageItem en Laravel, realpath en img.php).
     * @param  array  $params  Parámetros CRUDOS de la query.
     * @param  string  $cacheDir  Directorio de cache (storage/framework/image_cache).
     * @return array{path: string, mime: string}|null
     */
    public static function variante(string $imageFullPath, array $params, string $cacheDir): ?array
    {
        if (! is_file($imageFullPath)) {
            return null;
        }

        $validated = self::normalizarParams($params);

        // Formato: por defecto png si el origen es png, si no webp
        $originalFormat = strtolower(pathinfo($imageFullPath, PATHINFO_EXTENSION));
        $defaultFormat = ($originalFormat === 'png') ? 'png' : 'webp';
        $formatRequested = $validated['fmt'] ?? $defaultFormat;
        $quality = $validated['q'] ?? 70;

        // ¿Puede este entorno producir WebP?
        $gdSupportsWebp = false;
        if (extension_loaded('gd')) {
            try {
                $gdInfo = gd_info();
                $gdSupportsWebp = ! empty($gdInfo['WebP']) || ! empty($gdInfo['webp']);
            } catch (\Throwable $e) {
                $gdSupportsWebp = function_exists('imagecreatefromwebp');
            }
        }
        $imagickAvailable = extension_loaded('imagick');

        $format = $formatRequested;
        if ($formatRequested === 'webp' && ! $gdSupportsWebp && ! $imagickAvailable) {
            $format = ($originalFormat === 'png') ? 'png' : 'jpg';
        }

        // Clave de cache: parámetros NORMALIZADOS (mismo esquema en ambas rutas)
        $cacheFilename = md5($imageFullPath.serialize($validated)).'.'.$format;
        $cacheFullPath = rtrim($cacheDir, '/').'/'.$cacheFilename;

        if (is_file($cacheFullPath)) {
            if (filemtime($imageFullPath) <= filemtime($cacheFullPath)) {
                return ['path' => $cacheFullPath, 'mime' => self::mimeDeFormato($format)];
            }
        }

        try {
            ini_set('memory_limit', '256M');
            $manager = new ImageManager(new Driver);
            $image = $manager->read($imageFullPath);

            self::transformarImagen($image, $validated);

            if (! is_dir($cacheDir)) {
                mkdir($cacheDir, 0777, true, true);
            }

            // named arg 'quality:' — Intervention v3 filtra por nombre de opción
            $image->save($cacheFullPath, quality: $quality);
        } catch (\Throwable $e) {
            error_log('ImagenResize: fallo generando '.$cacheFilename.': '.$e->getMessage());

            return null;
        }

        error_log('ImagenResize: generada '.$cacheFilename);

        return ['path' => $cacheFullPath, 'mime' => self::mimeDeFormato($format)];
    }

    private static function mimeDeFormato(string $format): string
    {
        if ($format === 'webp') {
            return 'image/webp';
        }
        if ($format === 'png') {
            return 'image/png';
        }

        return 'image/jpeg';
    }

    /**
     * Transformaciones — transcripción fiel de ImagenesController::transformarImagen
     * (lee de los parámetros YA normalizados; las claves w/h/mw/mh/sharp tienen
     * la misma semántica que el validador original).
     */
    private static function transformarImagen($image, array $p): void
    {
        $currentWidth = $image->width();
        $currentHeight = $image->height();

        $width = $p['w'] ?? null;
        $height = $p['h'] ?? null;
        $maxWidth = $p['mw'] ?? null;
        $maxHeight = $p['mh'] ?? null;

        $cover = ! empty($p['cover']);
        $crop = ! empty($p['crop']);
        $contain = ! empty($p['contain']);

        if ($cover && ($width || $height)) {
            $width = $width ?? $currentWidth;
            $height = $height ?? $currentHeight;
            $image->cover($width, $height);
        } elseif ($crop && ($width || $height)) {
            $width = $width ?? $currentWidth;
            $height = $height ?? $currentHeight;
            $image->crop($width, $height);
        } elseif ($contain && ($width || $height)) {
            $width = $width ?? $currentWidth;
            $height = $height ?? $currentHeight;
            $image->contain($width, $height);
        } else {
            if ($width || $height) {
                $image = $image->scale($width, $height);
            }

            if ($maxWidth || $maxHeight) {
                if ($maxWidth && $image->width() > $maxWidth) {
                    $image = $image->scale($maxWidth, null);
                }
                if ($maxHeight && $image->height() > $maxHeight) {
                    $image = $image->scale(null, $maxHeight);
                }
            }
        }

        // Sharpen automático si la imagen se redujo (default7, como el original)
        $sharpLevel = $p['sharp'] ?? 7;
        if ($sharpLevel > 0 && ($image->width() < $currentWidth || $image->height() < $currentHeight)) {
            $image->sharpen($sharpLevel);
        }
    }
}
