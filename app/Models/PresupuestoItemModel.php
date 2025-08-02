<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PresupuestoItemModel extends Model
{
    use HasFactory;
    protected $table = 'carmaint_manager.ge_presupuesto_item';
    protected $primaryKey = 'presupuesto_item_id';

    const CREATED_AT = 'registro_fecha';
    const UPDATED_AT = null;
    
}
