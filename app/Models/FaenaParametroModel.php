<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FaenaParametroModel extends Model
{
    use HasFactory;
    protected $table = 'agroharvest_manager.ge_faena_parametro';
    protected $primaryKey = 'faena_parametor_id';

    const CREATED_AT = 'registro_fecha';
    const UPDATED_AT = null;
    
}
