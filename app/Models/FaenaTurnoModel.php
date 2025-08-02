<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FaenaTurnoModel extends Model
{
    use HasFactory;
    protected $table = 'carmaint_manager.ge_faena_turno';
    protected $primaryKey = 'faena_turno_id';

    const CREATED_AT = 'registro_fecha';
    const UPDATED_AT = null;
    
}
