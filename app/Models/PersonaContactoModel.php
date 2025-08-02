<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Users;
use App\Models\Person;

class PersonaContactoModel extends Model
{
    use HasFactory;
    protected $table = 'carmaint_person.pe_persona_contacto';
    protected $primaryKey = 'persona_contacto_id';

    const CREATED_AT = 'fecha_registro';
    const UPDATED_AT = null;

}
