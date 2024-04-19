<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentoTipoModel extends Model
{
    use HasFactory;
    protected $table = 'agroharvest_person.pe_documento_tipo';
    protected $primaryKey = 'documento_tipo_id';

    const CREATED_AT = 'registro_fecha';
    const UPDATED_AT = null;
    
}
