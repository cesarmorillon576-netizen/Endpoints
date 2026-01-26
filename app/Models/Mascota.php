<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MascotaModel extends Model
{
    protected $table = 'Mascotas';

    protected $fillable = [
        'nombre',
        'edad',
        'animal',
        'sexo',
        'imagen',
    ];
}
