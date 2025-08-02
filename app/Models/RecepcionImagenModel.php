<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecepcionImagenModel extends Model
{
    use HasFactory;
    protected $table = 'carmaint_garage.ga_recepcion_imagen';
    protected $primaryKey = 'recepcion_imagen_id';

    const CREATED_AT = 'registro_fecha';
    const UPDATED_AT = null;
    
}
