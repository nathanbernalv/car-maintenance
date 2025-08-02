<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrecioListaItemModel extends Model
{
    use HasFactory;
    protected $table = 'carmaint_manager.ge_precio_lista_item';
    protected $primaryKey = 'precio_lista_item_id';

    const CREATED_AT = 'registro_fecha';
    const UPDATED_AT = null;
    
}
