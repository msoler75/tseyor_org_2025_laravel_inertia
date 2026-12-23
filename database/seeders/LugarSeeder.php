<?php

namespace Database\Seeders;

use App\Models\Lugar;
use App\Models\LugarImagen;
use Illuminate\Database\Seeder;

class LugarSeeder extends Seeder
{
    /**
     * Genera lugares de ejemplo con tres imágenes asociadas a cada uno.
     */
    public function run(): void
    {
        Lugar::factory()
            ->count(4)
            ->create()
            ->each(function (Lugar $lugar): void {
                LugarImagen::factory()
                    ->for($lugar)
                    ->count(3)
                    ->sequence(fn ($sequence) => ['orden' => $sequence->index + 1])
                    ->create();
            });
    }
}
