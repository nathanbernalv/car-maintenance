<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecepcionCierreTipoModel extends Model
{
    use HasFactory;
    protected $table = 'carmaint_garage.ga_recepcion_cierre_tipo';
    protected $primaryKey = 'recepcion_cierre_tipo_id';

    const CREATED_AT = NULL;
    const UPDATED_AT = null;
    
}
