<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dulce extends Model
{
    public $timestamps = false;
    protected $table = 'Dulces';

    protected $fillable = [
        'id',
        'nombre',
        'sabor',
        'marca',
        'tipo',
        'id_juguete',
    ];

    public function imagen()
    {
        return $this->morphOne(Imagen::class, 'imagenable');
    }
}
