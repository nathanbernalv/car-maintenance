<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TemporeroModel extends Model
{
    use HasFactory;
    protected $table = 'agroharvest_manager.ge_temporero';
    protected $primaryKey = 'temporero_id';

    const CREATED_AT = 'registro_fecha';
    const UPDATED_AT = null;
    
}
