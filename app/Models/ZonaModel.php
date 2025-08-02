<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ZonaModel extends Model
{
    use HasFactory;
    protected $table = 'carmaint.eg_zona';
    protected $primaryKey = 'zona_id';

    const CREATED_AT = 'registro_fecha';
    const UPDATED_AT = null;
    
}
