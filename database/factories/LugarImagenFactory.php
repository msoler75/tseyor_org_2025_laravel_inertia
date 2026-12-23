<?php

namespace Database\Factories;

use App\Models\Lugar;
use App\Models\LugarImagen;
use Illuminate\Database\Eloquent\Factories\Factory;

class LugarImagenFactory extends Factory
{
    protected $model = LugarImagen::class;

    public function definition(): array
    {
        return [
            'lugar_id' => Lugar::factory(),
            'titulo' => $this->faker->sentence(3),
            'descripcion' => $this->faker->paragraph(2),
            'imagen' => '/almacen/medios/lugares/1/base_canarias_1.jpg',
            'orden' => 0,
        ];
    }
}
