<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProcedimientoTiempoModel extends Model
{
    use HasFactory;
    protected $table = 'carmaint_garage.ga_procedimiento_tiempo';
    protected $primaryKey = 'procedimiento_tiempo_id';

    const CREATED_AT = 'registro_fecha';
    const UPDATED_AT = null;
    
}
