<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FaenaGastoModel extends Model
{
    use HasFactory;
    protected $table = 'carmaint_manager.ge_faena_gasto';
    protected $primaryKey = 'faena_gasto_id';

    const CREATED_AT = 'registro_fecha';
    const UPDATED_AT = null;
    
}
