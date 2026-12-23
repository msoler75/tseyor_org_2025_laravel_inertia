<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LugarImagen extends Model
{
    use CrudTrait;
    use HasFactory;

    protected $table = 'lugar_imagenes';

    protected $fillable = [
        'lugar_id',
        'titulo',
        'descripcion',
        'imagen',
        'orden',
    ];

    public function lugar()
    {
        return $this->belongsTo(Lugar::class);
    }
}
