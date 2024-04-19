<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\UsuarioModel;
use App\Models\PersonaModel;
use App\Models\MandanteModel;
use App\Models\ComunaModel;

class MandanteController extends Controller
{
    
    static function set(Request $req) {

        $mandanteIn = form_parser($req->input('mandante'));
        $usuario = UsuarioModel::find(decode($_SESSION["user_session"], env('AGRO_KEY')));

        $mandante = new MandanteModel();
        $mandante->run = $mandanteIn->run;
        $mandante->nombre = $mandanteIn->nombre;
        $mandante->razon_social = $mandanteIn->razonSocial;
        $mandante->direccion = $mandanteIn->direccion;
        $mandante->comuna_id = $mandanteIn->comunaId;
        $mandante->registro_fecha = now();
        $mandante->usuario_id = $usuario->usuario_id;
        if ($mandante->save()) {

            return ['status'=>'success'];
        
        } else {
            return ['status'=>'error', 'msg'=>'Se ha producido un problema al intentar al macenar el mandante.'];
        }
    }

    static function getMandanteList() {

        $mandante = MandanteModel::all();
        $mandanteObj = ["data"=>[]];
        foreach ($mandante as $m) {

            $usuario = UsuarioModel::find($m->usuario_id);
            $persona = PersonaModel::find($usuario->persona_id);
            $comuna = ComunaModel::find($m->comuna_id);

            $mandanteObj["data"][] = 
                [
                    $m->mandante_id,
                    $m->nombre,
                    $m->run,
                    $m->razon_social,
                    $m->direccion,
                    $comuna->nombre,
                ];

        }
        return json_encode($mandanteObj);
    }

}

