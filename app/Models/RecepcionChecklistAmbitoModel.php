<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecepcionChecklistAmbitoModel extends Model
{
    use HasFactory;
    protected $table = 'carmaint_garage.ga_recepcion_checklist_ambito';
    protected $primaryKey = 'recepcion_ambito_id';

    const CREATED_AT = 'registro_fecha';
    const UPDATED_AT = null;
    
}
