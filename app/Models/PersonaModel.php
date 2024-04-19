<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Users;
use App\Models\Person;

class PersonaModel extends Model
{
    use HasFactory;
    protected $table = 'agroharvest_person.pe_persona';
    protected $primaryKey = 'persona_id';

    const CREATED_AT = 'fecha_registro';
    const UPDATED_AT = null;

}
