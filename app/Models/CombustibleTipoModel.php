<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CombustibleTipoModel extends Model
{
    use HasFactory;
    protected $table = 'carmaint_garage.ga_combustible_tipo';
    protected $primaryKey = 'combustible_tipo_id';

    const CREATED_AT = null;
    const UPDATED_AT = null;
    
}
