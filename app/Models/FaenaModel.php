<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FaenaModel extends Model
{
    use HasFactory;
    protected $table = 'agroharvest_manager.ge_faena';
    protected $primaryKey = 'faena_id';

    const CREATED_AT = 'registro_fecha';
    const UPDATED_AT = null;
    
}
