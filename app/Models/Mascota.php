<?php

namespace App\Models;  

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mascota extends Model
{
    
    protected $table = 'Mascotas';

    protected $fillable = ['nombre', 'edad', 'animal', 'sexo', 'imagen', ]; 
}