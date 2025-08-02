<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecepcionEstadoModel extends Model
{
    use HasFactory;
    protected $table = 'carmaint_garage.ga_recepcion_estado';
    protected $primaryKey = 'recepcion_estado_id';

    const CREATED_AT = NULL;
    const UPDATED_AT = null;
    
}
