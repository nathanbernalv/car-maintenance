<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FaenaGastoTipoModel extends Model
{
    use HasFactory;
    protected $table = 'carmaint_manager.ge_faena_gasto_tipo';
    protected $primaryKey = 'faena_gasto_tipo_id';

    const CREATED_AT = null;
    const UPDATED_AT = null;
    
}
