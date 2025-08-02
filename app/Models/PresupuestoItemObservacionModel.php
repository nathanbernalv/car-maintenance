<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PresupuestoItemObservacionModel extends Model
{
    use HasFactory;
    protected $table = 'carmaint_manager.ge_presupuesto_item_observacion';
    protected $primaryKey = 'presupuesto_item_observacion_id';

    const CREATED_AT = 'registro_fecha';
    const UPDATED_AT = null;
    
}
