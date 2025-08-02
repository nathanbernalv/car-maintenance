<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServicioModel extends Model
{
    use HasFactory;
    protected $table = 'carmaint_garage.ga_servicio';
    protected $primaryKey = 'servicio_id';

    const CREATED_AT = 'registro_fecha';
    const UPDATED_AT = null;
    
}
