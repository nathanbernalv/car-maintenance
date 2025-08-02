<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Users;
use App\Models\Person;

class UsuarioModel extends Model
{
    use HasFactory;
    protected $table = 'carmaint_authorization.au_usuario';
    protected $primaryKey = 'usuario_id';

    const CREATED_AT = 'fecha_modificacion';
    const UPDATED_AT = null;

}
