<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\UsuarioModel;
use App\Models\PersonaModel;

class AuthenticationController extends Controller
{
    
    static function checkLogin($user = null, $pass = null) {

        $usuario = UsuarioModel::where('alias', '=', $user)->get();

        if (!count($usuario) || !$user || !$pass) {
            return false;
        }

        $usuario_pass = decode($usuario[0]->contrasena, env('AGRO_KEY'));
        if ($usuario_pass != $pass || !$usuario[0]->vigencia) {
            return false;
        }

        $_SESSION["user_session"] = encode($usuario[0]->usuario_id, env('AGRO_KEY'));
        $usuario[0]->persona = PersonaModel::find($usuario[0]->persona_id);
        return $usuario[0];

    }

    static function sessionUser() {

        if (isset($_SESSION["user_session"]) && trim($_SESSION["user_session"]) != '') {

            \Log::debug("Session ".$_SESSION["user_session"]);

            $usuarioCode = $_SESSION["user_session"];
            $items = decode($usuarioCode, env('AGRO_KEY'));
            \Log::debug($items);
            $usuario_token = explode("&&", $items);
            \Log::debug($usuario_token);
            $usuario = UsuarioModel::where('usuario_id', '=', $usuario_token[0])->first();
            $usuario->persona = PersonaModel::find($usuario->persona_id);
            return $usuario;

        } else {

            \Log::debug("Session closed");
            return null;

        }
    }

}
