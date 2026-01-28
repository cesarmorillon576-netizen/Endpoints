<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Imagen extends Model
{
    protected $fillable = ['url'];

    public function imagenable()
    {
        return $this->morphTo();
    }
}
