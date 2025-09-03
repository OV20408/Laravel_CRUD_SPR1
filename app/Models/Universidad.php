<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Universidad extends Model
{
    //
    protected $table = 'universidad';

    public $timestamps = false;

    protected $fillable = ['direccion', 'nombre', 'telefono'];


}
