<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecepcionTipoModel extends Model
{
    use HasFactory;
    protected $table = 'carmaint_garage.ga_recepcion_tipo';
    protected $primaryKey = 'recepcion_tipo_id';

    const CREATED_AT = 'registro_fecha';
    const UPDATED_AT = null;
    
}
