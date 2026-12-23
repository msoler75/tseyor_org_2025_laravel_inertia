<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use App\Models\Lugar;
use App\Pigmalion\SEO;
use Illuminate\Http\Request;
use Inertia\Inertia;

class LugaresController extends Controller
{
    public static $ITEMS_POR_PAGINA = 12;

    public function index(Request $request)
    {
        $page = $request->input('page', 1);
        $buscar = $request->input('buscar');
        $query = Lugar::select(['nombre', 'slug', 'descripcion', 'imagen'])
            ->publicado();

        if ($buscar) {
            $query->buscar($buscar);
        }

        $resultados = $query->paginate(self::$ITEMS_POR_PAGINA, ['*'], 'page', $page)
            ->appends($request->except('page'));

        $todos = Lugar::select(['slug', 'nombre', 'categoria'])->take(1000)->get();

        return Inertia::render('Lugares/Index', [
            'listado' => $resultados,
            'todos' => $todos,
        ])
            ->withViewData(SEO::get('lugares'));
    }

    public function show($id)
    {
        if (is_numeric($id)) {
            $lugar = Lugar::findOrFail($id);
        } else {
            $lugar = Lugar::where('slug', $id)->firstOrFail();
        }

        $borrador = request()->has('borrador');
        $publicado = $lugar->visibilidad == 'P';
        $editor = optional(auth()->user())->can('administrar contenidos');
        if (! $lugar || (! $publicado && ! $borrador && ! $editor)) {
            abort(404);
        }

        $lugar->load('imagenes');

        $libros = [];

        // obtiene el campo 'libros' de $lugar, y separa por comas, y obtiene el slug
        if ($lugar->libros) {
            $slugs = preg_split("/[\s,]+/", $lugar->libros, -1, PREG_SPLIT_NO_EMPTY);
            $libros = Libro::whereIn('slug', $slugs)->get()->toArray();
        }

        $siguiente = Lugar::select(['id', 'slug', 'nombre', 'imagen'])
            ->publicado()
            ->where('nombre', '>', $lugar->nombre)->orderBy('nombre', 'asc')->first();

        $anterior = Lugar::select(['id', 'slug', 'nombre', 'imagen'])
            ->publicado()
            ->where('nombre', '<', $lugar->nombre)->orderBy('nombre', 'desc')->first();

        return Inertia::render('Lugares/Lugar', [
            'lugar' => $lugar,
            'libros' => $libros,
            'guias' => $lugar->guias(),
            'siguiente' => $siguiente,
            'anterior' => $anterior,
        ])
            ->withViewData(SEO::from($lugar));
    }
}
