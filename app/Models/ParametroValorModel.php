<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParametroValorModel extends Model
{
    use HasFactory;
    protected $table = 'agroharvest_manager.ge_parametro_valor';
    protected $primaryKey = 'parametro_valor_id';

    const CREATED_AT = 'registro_fecha';
    const UPDATED_AT = null;
    
}
