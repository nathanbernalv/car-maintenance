<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecepcionRevisionComentarioModel extends Model
{
    use HasFactory;
    protected $table = 'carmaint_garage.ga_recepcion_revision_comentario';
    protected $primaryKey = 'recepcion_revision_comentario_id';

    const CREATED_AT = 'registro_fecha';
    const UPDATED_AT = null;
    
}
