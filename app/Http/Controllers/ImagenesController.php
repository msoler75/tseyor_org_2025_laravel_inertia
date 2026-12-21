<?php

namespace App\Http\Controllers;

use App\Pigmalion\StorageItem;
use App\Support\ImagenResize;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class ImagenesController extends Controller
{
    /**
     * Quita la primera barra si es necesario
     */
    private function normalizarRuta($ruta)
    {
        if (strpos($ruta, '/') === 0) {
            $ruta = substr($ruta, 1);
        }

        if (strpos($ruta, 'almacen') === 0) {
            $ruta = substr($ruta, 8);
        }

        return $ruta;
    }

    public function size(Request $request)
    {
        $url = $request->input('url');
        if (! $url) {
            abort(400, 'Debe especificar la URL de la imagen');
        }

        // obtenemos las dimensiones de la imagen
        $r = self::info([$url]);

        $info = $r[$url];

        if (! $info) {
            // retorna respuesta json
            return response()->json(['error' => 'No se encontró la imagen'], 404)
            // expira en 1 minuto
                ->header('Expires', gmdate('D, d M Y H:i:s', time() + 60).' GMT');
        }

        // retorna respuesta json
        return response()->json(['width' => $info[0] ?? -1, 'height' => $info[1] ?? -1], 200)
        // cache de un año que no tenga que revalidarse:
            ->header('Cache-Control', 'public, max-age=2592000')
            // expira en 1 año
            ->header('Expires', gmdate('D, d M Y H:i:s', time() + 31536000).' GMT');
    }

    public function descargar(Request $request, $rutaImagen)
    {
        $sti = new StorageItem($rutaImagen);
        $imageFullPath = $sti->path;

        $params = $request->input();

        if (empty($params)) {
            $mime = File::mimeType($imageFullPath);

            return response()->file($imageFullPath, ['Content-Type' => $mime]);
        }

        // Núcleo compartido con public/img.php (entrada standalone sin Laravel):
        // MISMA transformación y MISMA clave de cache → variantes idénticas.
        $variante = ImagenResize::variante($imageFullPath, $params, storage_path('framework/image_cache'));

        if ($variante === null) {
            abort(404);
        }

        return response()->file($variante['path'], ['Content-Type' => $variante['mime']]);
    }

    public function mockupLibro($rutaImagen)
    {
        $rutaImagen = urldecode($rutaImagen);
        // Generar una clave única para el caché basada en la ruta de la imagen
        $cacheKey = 'mockup_libro_'.md5($rutaImagen);

        // Intentar recuperar la imagen del caché
        $mockupPath = Cache::remember($cacheKey, now()->addDays(365), function () use ($rutaImagen) {
            $fondoPath = storage_path('app/public/medios/mockups/seo-libros-bg.jpg');
            $sti = new StorageItem($rutaImagen);
            $libroImagenPath = $sti->path;

            $manager = new ImageManager(new Driver);

            // Crear las instancias de Image
            $fondo = $manager->read($fondoPath);
            $libro = $manager->read($libroImagenPath);

            // Calcular las dimensiones para la portada del libro
            $altoPortada = $fondo->height() * 0.9;    // 90% del alto del fondo
            $anchoPortada = $libro->width() * ($altoPortada / $libro->height());

            // Redimensionar la portada del libro manteniendo la proporción
            $libro->resize($anchoPortada, $altoPortada);

            // Calcular la posición para centrar la portada
            $posX = ($fondo->width() - $libro->width()) / 2;
            $posY = ($fondo->height() - $libro->height()) / 2;

            // Insertar la portada en el fondo
            $fondo = $fondo->place($libro, 'top-left', $posX, $posY);

            // Generar un nombre único para el archivo de salida
            $outputPath = storage_path('app/public/mockups/'.md5($rutaImagen).'.jpg');

            // Asegurar que el directorio existe
            File::makeDirectory(dirname($outputPath), 0755, true, true);

            // Guardar la imagen resultante
            $fondo->save($outputPath);

            // Devolver la ruta del archivo generado
            return $outputPath;
        });

        // Devolver la imagen resultante como respuesta HTTP de imagen
        return response()->file($mockupPath);
    }

    // devuelve la información de las dimensiones de un array de imágenes
    // usaremos doble cache: una cache individual para cada imagen, y una cache para cada grupo de imágenes

    // info para una imagen dada una url
    private static function info1(string $url)
    {
        $cache_key = 'imagen_info_'.$url;

        // Cache distinto según resultado: positivas365 días; negativas5 minutos.
        // Si no, una imagen pedida ANTES de subirla quedaba "no encontrada"
        // durante un año aunque luego se subiera (trampa vivida en la demo).
        $cached = Cache::get($cache_key);
        if ($cached !== null) {
            return $cached;
        }

        $sti = new StorageItem($url);
        $fullpath = $sti->path;

        // Verificar si el archivo existe
        if (! file_exists($fullpath)) {
            $result = false;
        } else {
            // Verificar si es un archivo SVG
            $extension = strtolower(pathinfo($fullpath, PATHINFO_EXTENSION));
            if ($extension === 'svg') {
                $result = self::getSvgDimensions($fullpath);
            } else {
                // Para otros formatos, usar getimagesize
                $result = @getimagesize($fullpath);
            }
        }

        Cache::put($cache_key, $result, $result ? now()->addDays(365) : now()->addMinutes(5));

        return $result;
    }

    /**
     * Extrae las dimensiones de un archivo SVG
     */
    private static function getSvgDimensions(string $filePath)
    {
        $svgContent = file_get_contents($filePath);
        if (! $svgContent) {
            return false;
        }

        // Crear un objeto SimpleXMLElement
        $xml = simplexml_load_string($svgContent);
        if (! $xml) {
            return false;
        }

        $width = null;
        $height = null;

        // Intentar obtener width y height de los atributos
        if (isset($xml['width'])) {
            $width = self::parseNumericValue((string) $xml['width']);
        }
        if (isset($xml['height'])) {
            $height = self::parseNumericValue((string) $xml['height']);
        }

        // Si no tenemos dimensiones, intentar obtenerlas del viewBox
        if (($width === null || $height === null) && isset($xml['viewBox'])) {
            $viewBox = explode(' ', (string) $xml['viewBox']);
            if (count($viewBox) >= 4) {
                $width = $width ?? (float) $viewBox[2];
                $height = $height ?? (float) $viewBox[3];
            }
        }

        // Si aún no tenemos dimensiones, usar valores por defecto
        if ($width === null || $height === null) {
            $width = $width ?? 300;  // Valor por defecto para SVG
            $height = $height ?? 150; // Valor por defecto para SVG
        }

        // Retornar en el mismo formato que getimagesize
        return [
            0 => (int) $width,
            1 => (int) $height,
            2 => IMAGETYPE_UNKNOWN, // SVG no tiene un tipo específico en getimagesize
            3 => "width=\"{$width}\" height=\"{$height}\"",
            'mime' => 'image/svg+xml',
            'channels' => null,
            'bits' => null,
        ];
    }

    /**
     * Convierte valores como "100px", "50%", "2em" a valores numéricos
     */
    private static function parseNumericValue(string $value)
    {
        // Remover unidades comunes y convertir a número
        $numericValue = preg_replace('/[^0-9.]/', '', $value);

        return $numericValue !== '' ? (float) $numericValue : null;
    }

    public static function info(array $imagenes)
    {
        if (count($imagenes) == 0) {
            return [];
        }
        if (count($imagenes) == 1) {
            return [$imagenes[0] => self::info1($imagenes[0])];
        }

        $group_id = md5(json_encode($imagenes));
        $cache_key = 'imagenes_info_group_'.$group_id;

        return Cache::remember($cache_key, now()->addDays(365), function () use ($imagenes) {

            $r = [];
            foreach ($imagenes as $url) {
                $info = ImagenesController::info1($url);
                if ($info) {
                    $r[$url] = $info;
                }
            }

            return $r;
        });
    }
}
