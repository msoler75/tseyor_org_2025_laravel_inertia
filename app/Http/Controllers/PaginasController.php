<?php

namespace App\Http\Controllers;

use App\Models\Contenido;
use App\Models\Audio;
use App\Models\Centro;
use App\Models\Contacto;
use App\Models\Equipo;
use App\Models\Experiencia;
use App\Models\Sala;
use App\Models\Comunicado;
use App\Models\Entrada;
use App\Models\Evento;
use App\Models\Galeria;
use App\Models\Inscripcion;
use App\Models\Libro;
use App\Models\Meditacion;
use App\Models\Pagina;
use App\Models\Psicografia;
use App\Models\User;
use App\Models\Video;
use App\Pigmalion\DiskUtil;
use App\Pigmalion\Markdown;
use App\Pigmalion\SEO;
use App\Services\MuularElectronico;
use App\Services\Testimonios;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class PaginasController extends Controller
{
    public static $ITEMS_POR_PAGINA = 20;

    // esto se usa solo par MCP
    public function index(Request $request)
    {
        $page = $request->input('page', 1);
        $buscar = $request->input('buscar');
        $query = Pagina::select(['ruta', 'titulo', 'visibilidad', 'updated_at'])
            ->publicada();

        if ($buscar) {
            $query->buscar($buscar);
        } else {
            $query->orderBy('ruta');
        }

        $resultados = $query->paginate(PaginasController::$ITEMS_POR_PAGINA, ['*'], 'page', $page)
            ->appends($request->except('page'));

        // obtener todas las paginas (usamos cualquier vista, esto va para MCP)
        return Inertia::render('Libros/Index', [
            'listado' => $resultados,
        ]);
    }

    public function descubre(Request $request)
    {
        $page = $request->input('page', 1);

        $query = Pagina::select(['ruta', 'titulo', 'imagen', 'descripcion', 'visibilidad', 'updated_at'])
            ->publicada()
            // debe tener el campo texto
            ->where('descubre', true);

        $query->orderBy('ruta');

        $resultados = $query->paginate(PaginasController::$ITEMS_POR_PAGINA, ['*'], 'page', $page)
            ->appends($request->except('page'));

        // obtener todas las paginas (usamos cualquier vista, esto va para MCP)
        return Inertia::render('Descubre', [
            'listado' => $resultados,
        ]);
    }

    public function show(Request $request, $ruta = null)
    {
        $path = $request->path();

        // se añadió este parámetro opcional para hacer posible los test
        if ($ruta) {
            $path = $ruta;
        }

        // \Log::info("PaginasController::show $path");

        $pagina = Pagina::where('ruta', $path)->first();

        if (! $pagina) {
            abort(404);
        }

        $borrador = request()->has('borrador');
        $publicado = $pagina->visibilidad == 'P';
        $editor = optional(auth()->user())->can('administrar contenidos');
        if (! $publicado && ! $borrador && ! $editor) {
            abort(404); // Item no encontrado o no autorizado
        }

        // toma el texto de la entrada, obtiene las imagenes, y de cada una de ellas, obtiene las dimensiones
        $imagenes = Markdown::images($pagina->texto);
        $imagenesInfo = ImagenesController::info($imagenes);

        return Inertia::render('Pagina', [
            'pagina' => $pagina,
            'imagenesInfo' => $imagenesInfo,
        ])
            ->withViewData(SEO::from($pagina));
    }

    public function filosofia()
    {
        return Inertia::render('Filosofia')
            ->withViewData(SEO::get('filosofia'));
    }

    public function temas()
    {
        $categorias = [
            ['key' => 'El cambio de era', 'icono' => 'ph:planet-duotone'],
            ['key' => 'Quiénes somos realmente', 'icono' => 'ph:sparkle-duotone'],
            ['key' => 'El camino de autodescubrimiento', 'icono' => 'ph:eye-duotone'],
            ['key' => 'Hacia las Sociedades Armónicas', 'icono' => 'ph:users-three-duotone'],
        ];

        $categoriaPorSlug = [
            'confederacion-de-mundos-habitados-de-la-galaxia' => 'El cambio de era',
            'el-rayo-sincronizador' => 'El cambio de era',
            'salto-cuantico' => 'El cambio de era',
            'especializacion' => 'Quiénes somos realmente',
            'la-autoobservacion' => 'El camino de autodescubrimiento',
            'retroalimentacion' => 'Hacia las Sociedades Armónicas',
            'espejos' => 'Hacia las Sociedades Armónicas',
            'las-sociedades-armonicas' => 'Hacia las Sociedades Armónicas',
        ];

        $paginas = Pagina::select(['ruta', 'titulo', 'imagen', 'descripcion', 'orden'])
            ->publicada()
            ->where('filosofia', true)
            ->orderBy('orden')
            ->get();

        $groups = [];
        foreach ($paginas as $pagina) {
            $cat = $categoriaPorSlug[$pagina->ruta] ?? 'Otras';
            $groups[$cat][] = $pagina;
        }

        $paginasPorCategoria = [];
        foreach ($categorias as $cat) {
            if (isset($groups[$cat['key']])) {
                $paginasPorCategoria[] = [
                    'categoria' => $cat['key'],
                    'icono' => $cat['icono'],
                    'paginas' => $groups[$cat['key']],
                ];
            }
        }

        // las páginas marcadas cuyo slug no está en el mapa van a «Otros temas»
        if (isset($groups['Otras'])) {
            $paginasPorCategoria[] = [
                'categoria' => 'Otros temas',
                'icono' => 'ph:compass-duotone',
                'paginas' => $groups['Otras'],
            ];
        }

        return Inertia::render('Filosofia/Temas', [
            'paginasPorCategoria' => $paginasPorCategoria,
        ])
            ->withViewData(SEO::get('filosofia'));
    }

    public function portada($component = 'Portada')
    {
        $hay_proximos_eventos = Evento::publicado()
            ->where(function ($q) {
                $q->where('fecha_inicio', '>=', now())
                    ->orWhere(function ($q2) {
                        $q2->where('fecha_inicio', '<=', now())
                            ->where('fecha_fin', '>=', now());
                    });
            })
            ->exists();

        $stats = Cache::remember('stats_portada', now()->addDay(), function () {
            return [
                'comunicados' => Comunicado::publicado()->count(),
                'libros' => Libro::publicado()->count(),
                'usuarios' => User::count(),
                'audios' => Audio::publicado()->count(),
                'entradas' => Entrada::publicado()->count(),
                'meditaciones' => Meditacion::publicado()->count(),
                'videos' => Video::publicado()->count(),
                'centros' => Centro::count(),
            ];
        });

        $usuariosImagenes = DiskUtil::obtenerImagenes('/almacen/medios/portada/usuarios');
        shuffle($usuariosImagenes);

        return Inertia::render(
            $component,
            [
                'hayProximosEventos' => $hay_proximos_eventos,
                'stats' => $stats,
                'paginasFilosofia' => Pagina::select(['ruta', 'titulo', 'imagen', 'descripcion'])
                    ->publicada()
                    ->where('filosofia', true)
                    ->orderBy('orden')
                    ->limit(4)
                    ->get(),
                'entradasRecientes' => Entrada::publicada()
                    ->latest('published_at')
                    ->limit(24)
                    ->get(['slug', 'titulo', 'imagen', 'descripcion', 'published_at'])
                    ->map(fn ($e) => [
                        'slug' => $e->slug,
                        'titulo' => $e->titulo,
                        'imagen' => $e->imagen,
                        'descripcion' => $e->descripcion,
                        'fecha' => $e->published_at ? date('j M Y', strtotime($e->published_at)) : '',
                        'ruta' => route('entrada', $e->slug),
                    ]),
                'usuariosImagenes' => $usuariosImagenes,
                'meditaciones' => Audio::publicado()
                    ->orderByRaw('id = ? desc', [116]) // meditación diaria fijada: T1038 (La consciencia necesita paz...)
                    ->latest()
                    ->limit(20)
                    ->get(['id', 'titulo', 'slug', 'audio']),
            ]
        );
    }

    public function biblioteca()
    {

        // no aparecen en novedades
        $colecciones_excluidas = ['comunicados', 'eventos', 'audios', 'paginas', 'informes', 'normativas', 'audios', 'meditaciones', 'terminos', /* 'lugares', */ 'guias', 'experiencias'];

        $campos = ['slug_ref', 'titulo', 'imagen', 'descripcion', 'fecha', 'coleccion', 'visibilidad'];

        $novedades = Contenido::select($campos)
                ->publicado()
                ->whereNotIn('coleccion', $colecciones_excluidas)
                ->latest('updated_at')
                ->take(4)
                ->get();

        return Inertia::render(
            'Biblioteca',
            [
                'stats' => Cache::remember('stats_biblioteca', now()->addDay(), function () use ($novedades){
                    return [
                        'comunicados' => Comunicado::publicado()->count(),
                        'libros' => Libro::publicado()->count(),
                        'audios' => Audio::publicado()->count(),
                        'entradas' => Entrada::publicado()->count(),
                        'videos' => Video::publicado()->count(),
                        'meditaciones' => Meditacion::publicado()->count(),
                        'psicografias' => Psicografia::count(),
                        ];
                        }),
                'novedades' =>$novedades
            ]
        )
            ->withViewData(SEO::get('biblioteca'));
    }

    public function comunidad()
    {
        $stats = Cache::remember('stats_comunidad', now()->addDay(), function () {
            return [
                'galerias' => Galeria::count(),
                'experiencias' => Experiencia::count(),
                'equipos' => Equipo::count(),
                'salas' => Sala::count(),
                'centros' => Centro::count(),
                'eventos' => Evento::count(),
                'usuarios' => User::count(),
                'contactos' => Contacto::count(),
            ];
        });

        return Inertia::render('Comunidad', [
            'stats' => $stats,
        ]);
    }

    /**
     * Quiénes somos: entradas recientes del blog + testimonios (rotan en cada visita).
     */
    public function quienesSomos()
    {
        return Inertia::render('QuienesSomos/Index', [
            'entradasRecientes' => Entrada::publicada()
                ->latest('published_at')
                ->limit(4)
                ->get(['slug', 'titulo', 'imagen', 'descripcion', 'published_at'])
                ->map(fn ($e) => [
                    'slug' => $e->slug,
                    'titulo' => $e->titulo,
                    'imagen' => $e->imagen,
                    'descripcion' => $e->descripcion,
                    'fecha' => $e->published_at ? date('j M Y', strtotime($e->published_at)) : '',
                ]),
            // 3 testimonios aleatorios en cada visita (evita siempre los mismos).
            'testimonios' => collect(Testimonios::all())->shuffle()->take(4)->all(),
        ])
            ->withViewData(SEO::get('quienes-somos'));
    }

    /**
     * Panel del miembro: equipos, inscripciones pendientes y saldo del Muular Electrónico.
     */
    public function miembros()
    {
        $user = auth()->user();

        $inscripcionesPendientes = 0;
        $inscripcionesTotales = 0;
        if ($user) {
            $estadosFinalizados = ['finalizado', 'duplicada', 'nointeresado', 'abandonado', 'nocontesta', 'caducada'];
            $inscripcionesPendientes = Inscripcion::where('user_id', $user->id)
                ->whereNotIn('estado', $estadosFinalizados)
                ->count();
            $inscripcionesTotales = Inscripcion::where('user_id', $user->id)->count();
        }

        // Saldo del Muular Electrónico (cargado en servidor, sin AJAX)
        $saldo = '';
        if ($user) {
            try {
                $resp = MuularElectronico::saldo();
                $data = $resp instanceof \Illuminate\Http\JsonResponse ? $resp->getData(true) : [];
                if (isset($data['error'])) {
                    $saldo = 'Error';
                } else {
                    $saldo = $data['saldo'] ?? '';
                }
            } catch (\Throwable $e) {
                Log::warning('MuularElectronico saldo (miembros): '.$e->getMessage());
                $saldo = 'Error';
            }
        }

        return Inertia::render('Miembros', [
            'misEquipos' => $user ? $user->equipos()->count() : 0,
            'esMuul' => $user && $user->grupos()->where('slug', 'muul')->exists(),
            'esIniciado' => $user && $user->esIniciado(),
            'inscripcionesPendientes' => $inscripcionesPendientes,
            'inscripcionesTotales' => $inscripcionesTotales,
            'userSettings' => $user->settings ?? [],
            'saldo' => $saldo,
        ]);
    }
}
