<?php

namespace Database\Factories;

use App\Models\Lugar;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class LugarFactory extends Factory
{
    protected $model = Lugar::class;

    /**
     * Slugs reales de guías estelares para probar la relación CSV `guias`.
     */
    protected array $guiaSlugs = [
        'aium-om',
        'alux-pen',
        'aumnor',
        'eanur-om',
        'exael',
        'icotrem',
        'jalied',
        'melcor',
    ];

    public function definition(): array
    {
        $prefijo = $this->faker->randomElement([
            'Centro',
            'Enclave',
            'Casa',
            'Templo',
            'Base',
            'Puerto',
            'Valle',
            'Mirador',
        ]);

        $nombre = $prefijo.' '.$this->faker->unique()->lastName();
        $slug = Str::slug($nombre).'-'.$this->faker->unique()->numberBetween(1000, 9999);

        $guias = $this->faker->randomElements($this->guiaSlugs, $this->faker->numberBetween(1, 3));

        return [
            'nombre' => $nombre,
            'slug' => $slug,
            'descripcion' => $this->faker->paragraph(2),
            'categoria' => $this->faker->randomElement(['Bases', 'Centros', 'Enclaves', 'Naturaleza']),
            'texto' => $this->faker->paragraph(4),
            'libros' => 'los-guias-estelares',
            'guias' => implode(', ', $guias),
            'relacionados' => null,
            'imagen' => '/almacen/medios/lugares/1/base_canarias_1.jpg',
            'visibilidad' => 'P',
        ];
    }
}
