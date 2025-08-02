<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecepcionCheckImagenModel extends Model
{
    use HasFactory;
    protected $table = 'carmaint_garage.ga_recepcion_check_imagen';
    protected $primaryKey = 'recepcion_check_imagen_id';

    const CREATED_AT = 'registro_fecha';
    const UPDATED_AT = null;
    
}
