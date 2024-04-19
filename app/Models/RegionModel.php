<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RegionModel extends Model
{
    use HasFactory;
    protected $table = 'agroharvest.eg_region';
    protected $primaryKey = 'region_id';

    const CREATED_AT = 'registro_fecha';
    const UPDATED_AT = null;
    
}
