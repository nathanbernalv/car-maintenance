<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TurnoProduccionModel extends Model
{
    use HasFactory;
    protected $table = 'agroharvest_manager.ge_turno_produccion';
    protected $primaryKey = 'turno_produccion_id';

    const CREATED_AT = 'registro_fecha';
    const UPDATED_AT = null;
    
}
