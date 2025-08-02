<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MovilModel extends Model
{
    use HasFactory;
    protected $table = 'carmaint_garage.ga_movil';
    protected $primaryKey = 'movil_id';

    const CREATED_AT = 'registro_fecha';
    const UPDATED_AT = null;

}
