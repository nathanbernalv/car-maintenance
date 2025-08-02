<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Users;
use App\Models\Person;

class AccesoModel extends Model
{
    use HasFactory;
    protected $table = 'carmaint_authorization.au_acceso';
    protected $primaryKey = 'acceso_id';

    const CREATED_AT = 'fecha_modificacion';
    const UPDATED_AT = null;

}
