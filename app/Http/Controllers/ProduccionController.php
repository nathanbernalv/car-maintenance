<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\UsuarioModel;
use App\Models\FaenaModel;
use App\Models\FaenaTurnoModel;
use App\Models\PersonaModel;
use App\Models\ComunaModel;
use App\Models\MandanteModel;
use App\Models\TurnoProduccionModel;
use App\Models\TemporeroModel;

class ProduccionController extends Controller
{
    
    static function set(Request $req) {

        \Log::debug("Produccion a anular ".$req->input("produccion_id"));

        $faena = $req->input("ids");
        $produccion_id = $req->input("produccion_id");
        $ids = explode("-", $faena);
        $faena_id = $ids[0];
        $turno_id = $ids[1];
        $temporero_id = $req->input("temporero_id");
        $produccion_tarro = $req->input("produccion_tarro");
        $produccion_kilo = $req->input("produccion_kilo");

        $temporero = TemporeroModel::find($temporero_id);

        if ($produccion_id) {
            $produccion = TurnoProduccionModel::find($produccion_id);
            $produccion->nulo_estado = 1;
            $produccion->nulo_usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
            $produccion->nulo_registro_fecha = date("Y-m-d H:i:s");
            $produccion->save();
        }

        $produccion = new TurnoProduccionModel();
        $produccion->faena_turno_id = $turno_id;
        $produccion->temporero_id = $temporero->temporero_id;
        $produccion->produccion_unitaria = $produccion_tarro;
        $produccion->produccion_kilo = $produccion_kilo;
        $produccion->registro_fecha = date("Y-m-d H:i:s");
        $produccion->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));

        if ($produccion->save()) {
            return ["status"=>"success", "produccion_id"=>$produccion->turno_produccion_id];
        } else {
            return ["status"=>"error"];
        }

    }

}

