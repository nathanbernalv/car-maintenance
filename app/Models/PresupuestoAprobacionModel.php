<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PresupuestoAprobacionModel extends Model
{
    use HasFactory;
    protected $table = 'carmaint_manager.ge_presupuesto_aprobacion';
    protected $primaryKey = 'presupuesto_aprobacion_id';

    const CREATED_AT = 'aprobado_registro_fecha';
    const UPDATED_AT = null;
    
}
