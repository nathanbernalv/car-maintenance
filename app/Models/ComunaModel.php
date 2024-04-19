<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComunaModel extends Model
{
    use HasFactory;
    protected $table = 'agroharvest.eg_comuna';
    protected $primaryKey = 'comuna_id';

    const CREATED_AT = 'registro_fecha';
    const UPDATED_AT = null;
    
}
