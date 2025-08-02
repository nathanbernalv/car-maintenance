<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;

use App\Models\FabricanteModeloModel;

class FabricanteController extends Controller
{
    static function addModelo(Request $req) {

        $modeloNombre = $req->input('modelo');
        $fabricante = $req->input('fabricante');

        $modelo = new FabricanteModeloModel();
        $modelo->fabricante_id = $fabricante;
        $modelo->modelo = $modeloNombre;
        $modelo->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
        $modelo->fecha_creacion = date('Y-m-d H:m:s');

        if ($modelo->save()) {
            return ['status'=>'success', 'modelo_id' => $modelo->fabricante_modelo_id];
        } else {
            return ['status'=>'error', 'msg' => 'Se ha producido un problema al crear el nuevo modelo.'];
        }

    }

}
