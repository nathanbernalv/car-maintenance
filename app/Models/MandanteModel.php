<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MandanteModel extends Model
{
    use HasFactory;
    protected $table = 'agroharvest_manager.ge_mandante';
    protected $primaryKey = 'mandante_id';

    const CREATED_AT = 'registro_fecha';
    const UPDATED_AT = null;
    
}
