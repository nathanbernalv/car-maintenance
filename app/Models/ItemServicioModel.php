<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemServicioModel extends Model
{
    use HasFactory;
    protected $table = 'carmaint_manager.ge_item_servicio';
    protected $primaryKey = 'item_servicio_id';

    const CREATED_AT = null;
    const UPDATED_AT = null;
    
}
