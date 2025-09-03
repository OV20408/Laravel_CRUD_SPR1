<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Capacitacion extends Model
{
    //
    protected $table = 'capacitacion';
    public $timestamps = false;

    protected $fillable = ['nombre','descripcion'];

}
