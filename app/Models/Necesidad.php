<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Necesidad extends Model
{
    //
    protected $table = 'necesidad';

    // La tabla no tiene created_at/updated_at
    public $timestamps = false;

    protected $fillable = ['descripcion', 'tipo'];


}
