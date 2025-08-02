<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParametroModel extends Model
{
    use HasFactory;
    protected $table = 'carmaint_manager.ge_parametro';
    protected $primaryKey = 'parametro_id';

    const CREATED_AT = 'registro_fecha';
    const UPDATED_AT = null;
    
}
