<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MovilCarroceriaModel extends Model
{
    use HasFactory;
    protected $table = 'carmaint_garage.ga_movil_carroceria';
    protected $primaryKey = 'movil_carroceria_id';

    const CREATED_AT = 'registro_fecha';
    const UPDATED_AT = null;

}
