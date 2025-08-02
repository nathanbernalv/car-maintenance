<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Users;
use App\Models\Person;

class PerfilAccionModel extends Model
{
    use HasFactory;
    protected $table = 'carmaint_authorization.au_perfil_accion';
    protected $primaryKey = 'perfil_accion_id';

    const CREATED_AT = 'fecha_modificacion';
    const UPDATED_AT = null;

}
