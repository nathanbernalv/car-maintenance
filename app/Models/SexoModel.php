<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SexoModel extends Model
{
    use HasFactory;
    protected $table = 'agroharvest_person.pe_sexo';
    protected $primaryKey = 'sexo_id';

    const CREATED_AT = 'registro_fecha';
    const UPDATED_AT = null;
    
}
