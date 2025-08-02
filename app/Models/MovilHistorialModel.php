<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MovilHistorialModel extends Model
{
    use HasFactory;
    protected $table = 'carmaint_garage.ga_movil_historial';
    protected $primaryKey = 'movil_historial_id';

    const CREATED_AT = 'registro_fecha';
    const UPDATED_AT = null;

}
