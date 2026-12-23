<?php

namespace App\Models;

use App\Traits\EsCategorizable;
use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Collection;
use Laravel\Scout\Searchable;

class Guia extends ContenidoBaseModel
{
    use CrudTrait;
    use EsCategorizable;
    use Searchable;

    // incluye la categoría 'todos'
    public $incluyeCategoriaTodos = 'Todos';

    protected $fillable = [
        'nombre',
        'slug',
        'categoria',
        'descripcion',
        'texto',
        'imagen',
        'bibliografia',
        'libros',
        'visibilidad',
    ];

    /**
     * Lugares asociados a esta guía, resueltos a partir del campo CSV `guias` de los lugares.
     */
    public function lugares(): Collection
    {
        if (empty($this->slug)) {
            return new Collection();
        }

        return Lugar::query()
            ->where('guias', 'like', '%'.$this->slug.'%')
            ->get()
            ->filter(function (Lugar $lugar) {
                return in_array($this->slug, Lugar::parseSlugList($lugar->guias), true);
            })
            ->values();
    }

    // obtiene el texto para el buscador, lo que nos interesa que encuentre de este contenido
    public function getTextoContenidoBuscador()
    {
        // incluimos la descripción breve en la búsqueda
        return $this->descripcion;
    }

    /**
     * Solo se indexa si acaso está publicado
     */
    public function shouldBeSearchable(): bool
    {
        return $this->visibilidad == 'P';
    }
}
