<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PresupuestoItemImagenModel extends Model
{
    use HasFactory;
    protected $table = 'carmaint_manager.ge_presupuesto_item_imagen';
    protected $primaryKey = 'presupuesto_item_imagen_id';

    const CREATED_AT = 'registro_fecha';
    const UPDATED_AT = null;
    
}
