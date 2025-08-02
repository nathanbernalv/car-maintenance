<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\UsuarioModel;
use App\Models\FaenaModel;

class FaenaEstadoController extends Controller
{
    
    static function set(Request $req) {

        $faenaIn = form_parser($req->input('faena'));
        $usuario = UsuarioModel::find(decode($_SESSION["user_session"], env('AGRO_KEY')));
        \Log::debug($usuario);
        $faena = new FaenaModel();
        $faena->mandante_id = $faenaIn->mandanteId;
        $faena->comuna_id = $faenaIn->comunaId;
        $faena->aclaratoria = $faenaIn->aclaratoria;
        $faena->nombre = $faenaIn->nombre;
        $faena->descripcion = $faenaIn->descripcion;
        $faena->registro_fecha = now();
        $faena->usuario_id = $usuario->usuario_id;
        $faena->save();
        
    }

}

