<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PresupuestoTipoModel extends Model
{
    use HasFactory;
    protected $table = 'carmaint_manager.ge_presupuesto_tipo';
    protected $primaryKey = 'presupuesto_tipo_id';

    const CREATED_AT = 'registro_fecha';
    const UPDATED_AT = null;
    
}
