<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Scout\Searchable;

class Lugar extends ContenidoBaseModel
{
    use CrudTrait;
    use HasFactory;
    use Searchable;

    protected $table = 'lugares';

    protected $fillable = [
        'nombre',
        'slug',
        'descripcion',
        'categoria',
        'imagen',
        'texto',
        'libros',
        'guias',
        'relacionados',
        'visibilidad',
    ];

    public function imagenes(): HasMany
    {
        return $this->hasMany(LugarImagen::class)->orderBy('orden')->orderBy('id');
    }

    /**
     * Divide una lista de slugs separados por comas, punto y coma,
     * espacios o saltos de línea en un array de slugs únicos.
     */
    public static function parseSlugList(?string $value): array
    {
        $slugs = preg_split('/[\s,;]+/', (string) $value, -1, PREG_SPLIT_NO_EMPTY);

        return array_values(array_unique($slugs));
    }

    /**
     * Guías estelares asociadas al lugar, resueltas a partir del campo CSV `guias`.
     */
    public function guias(): Collection
    {
        $slugs = self::parseSlugList($this->guias);

        if (empty($slugs)) {
            return new Collection();
        }

        return Guia::whereIn('slug', $slugs)->get();
    }

    /**
     * Solo se indexa si acaso está publicado
     */
    public function shouldBeSearchable(): bool
    {
        return $this->visibilidad == 'P' && ! $this->deleted_at;
    }

    /**
     * Get the indexable data array for the model.
     *
     * @return array<string, mixed>
     */
    public function toSearchableArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->nombre,
            'description' => $this->descripcion,
            'content' => strip_tags((string) $this->texto),
            'categoria' => $this->categoria,
            'slug' => $this->slug,
        ];
    }
}
