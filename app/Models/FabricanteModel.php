<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FabricanteModel extends Model
{
    use HasFactory;
    protected $table = 'carmaint_garage.ga_fabricante';
    protected $primaryKey = 'fabricante_id';

    const CREATED_AT = 'registro_fecha';
    const UPDATED_AT = null;
    
}
