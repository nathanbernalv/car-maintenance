<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;

use App\Models\PersonaModel;
use App\Models\PersonaContactoModel;

class PersonaController extends Controller
{
    static function getPersonaRut(Request $req) {

        $persona_juridica_flag = $req->input("personaJuridicaFlag");
        $persona = 
            PersonaModel::
                whereRaw("UPPER(TRIM(documento_id)) = '".strtoupper(trim($req->input('documentoId')))."' AND persona_juridica_flag = '".$persona_juridica_flag."'")
                ->get()
                ->first();

        \Log::debug($persona);

        if ($persona) {

            $contacto = PersonaContactoModel::where("persona_id", "=", $persona->persona_id)->orderBy('fecha_registro', 'DESC')->get()->first();
            $persona->contacto = $contacto;

            return ['status'=>'founded', 'persona' => $persona];

        } else {

            return ['status'=>'not-found', 'msg' => 'Persona no encontrado.'];

        }

    }

}
