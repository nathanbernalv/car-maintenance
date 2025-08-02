<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PresupuestoImagenModel extends Model
{
    use HasFactory;
    protected $table = 'carmaint_manager.ge_presupuesto_imagen';
    protected $primaryKey = 'presupuesto_imagen_id';

    const CREATED_AT = 'registro_fecha';
    const UPDATED_AT = null;
    
}
