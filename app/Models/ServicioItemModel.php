<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServicioItemModel extends Model
{
    use HasFactory;
    protected $table = 'carmaint_garage.ga_servicio_item';
    protected $primaryKey = 'servicio_item_id';

    const CREATED_AT = 'registro_fecha';
    const UPDATED_AT = null;
    
}
