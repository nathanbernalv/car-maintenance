<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FabricanteModeloModel extends Model
{
    use HasFactory;
    protected $table = 'carmaint_garage.ga_fabricante_modelo';
    protected $primaryKey = 'fabricante_modelo_id';

    const CREATED_AT = 'fecha_creacion';
    const UPDATED_AT = null;
    
}
