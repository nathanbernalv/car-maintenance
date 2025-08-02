<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrecioListaModel extends Model
{
    use HasFactory;
    protected $table = 'carmaint_manager.ge_precio_lista';
    protected $primaryKey = 'preciol_lista_id';

    const CREATED_AT = 'registro_fecha';
    const UPDATED_AT = null;
    
}
