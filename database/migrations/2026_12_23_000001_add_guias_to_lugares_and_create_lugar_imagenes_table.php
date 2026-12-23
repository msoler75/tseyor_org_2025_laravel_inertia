<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lugares', function (Blueprint $table) {
            $table->string('guias', 255)->nullable()->after('libros');
        });

        Schema::create('lugar_imagenes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lugar_id')->constrained('lugares')->cascadeOnDelete();
            $table->string('titulo')->nullable();
            $table->text('descripcion')->nullable();
            $table->string('imagen');
            $table->unsignedSmallInteger('orden')->default(0);
            $table->timestamps();

            $table->index(['lugar_id', 'orden']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lugar_imagenes');

        Schema::table('lugares', function (Blueprint $table) {
            $table->dropColumn('guias');
        });
    }
};
