<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\UsuarioModel;
use App\Models\FaenaModel;
use App\Models\FaenaTurnoModel;
use App\Models\FaenaParametroModel;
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

        /*if ($produccion_id) {
            $produccion = TurnoProduccionModel::find($produccion_id);
            $produccion->nulo_estado = 1;
            $produccion->nulo_usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
            $produccion->nulo_registro_fecha = date("Y-m-d H:i:s");
            $produccion->save();
        }*/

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

    static function getHistoria(Request $req) {

        $faena_ids = explode("-", $req->input("faena_id"));
        $temporero_id = $req->input("temporero_id");

        \Log::debug($faena_ids);

        $produccion =
            TurnoProduccionModel::
                selectRaw("
                    ge_turno_produccion.turno_produccion_id turno_produccion_id,
                    ge_turno_produccion.registro_fecha registro_fecha,
                    ge_temporero.temporero_id temporero_id,
                    pe_persona.nombres nombres,
                    pe_persona.paterno paterno,
                    pe_persona.materno materno,
                    ge_turno_produccion.produccion_unitaria produccion_unitaria,
                    ge_turno_produccion.produccion_kilo produccion_kilo,
                    ge_turno_produccion.nulo_estado nulo_estado,
                    ge_turno_produccion.usuario_id usuario_id
                ") 
                ->join('agroharvest_manager.ge_faena_turno', 'ge_turno_produccion.faena_turno_id', 'ge_faena_turno.faena_turno_id') 

                ->join('agroharvest_manager.ge_temporero', 'ge_turno_produccion.temporero_id', 'ge_temporero.temporero_id') 
                ->join('agroharvest_person.pe_persona', 'ge_temporero.persona_id', 'pe_persona.persona_id')

                ->where("ge_faena_turno.faena_id", "=", $faena_ids[0])
                ->where("ge_turno_produccion.temporero_id", "=", $temporero_id)
                ->get();

        \Log::debug($produccion);

        $parametro = FaenaParametroModel::where("faena_id", "=", $faena_ids[0])->orderBy('registro_fecha', 'desc')->get()->first();

        if (!count($produccion)) {
            $html='<tr><td><h3 class="alert alert-warning">Temporero aún sin entregas</h3></td></tr>';
            return ["status"=>"success", "html"=>$html];
        }


        $html = '
            <tr>
                <th colspan="5"><h4> Temporero <b>'.$produccion[0]->nombres.' '.$produccion[0]->paterno.' '.$produccion[0]->materno.'</b></h4></th>
            </tr>
            <tr>
                <th>#</th>
                <th>Registro</th>
                <th>'.$parametro->recoleccion_unitaria_medida.'</th>
                <th>'.$parametro->produccion_unitaria_medida.'</th>
                <th>Usuario</th>
            </tr>';
        
        $unitario_total = 0;
        $kilo_total = 0;
        foreach($produccion as $p) {
            $date = strtotime($p->registro_fecha); 
            $usuario = UsuarioModel::find($p->usuario_id);
            $html.='
                <tr>
                    <td>'.($p->nulo_estado?'<strike>'.$p->temporero_id.'</strike>':$p->temporero_id).'</td>
                    <td>'.($p->nulo_estado?'<strike>'.date('d/m/Y H:i:s', $date).'</strike>':date('d/m/Y H:i:s', $date)).'</td>
                    <td>'.($p->nulo_estado?'<strike>'.number_format($p->produccion_unitaria, 0, ',', '.').'</strike>':number_format($p->produccion_unitaria, 0, ',', '.')).'</td>
                    <td>'.($p->nulo_estado?'<strike>'.number_format($p->produccion_kilo, 0, ',', '.').'</strike>':number_format($p->produccion_kilo, 0, ',', '.')).'</td>
                    <td width="5%">'.$usuario->alias.'</td>
                    <td width="1%">
                        '.(!$p->nulo_estado?
                        '<button type="button" class="btn btn-sm btn-danger" onclick="if (confirm(\'Está seguro de anular este registro de producción?\')) { unsetTurnoProduccion(\''.$p->turno_produccion_id.'\'); }"><i class="material-icons">delete</button>':'').'
                    </td>
                </tr>';
            $unitario_total+=$p->produccion_unitaria;
            $kilo_total+=$p->produccion_kilo;
        }

        $html.='
            <tr>
                <th>&nbsp;</th>
                <th>Total</th>
                <th>'.number_format($unitario_total, 0, ',', '.').'</th>
                <th>'.number_format($kilo_total, 0, ',', '.').'</th>
            </tr>';

        return ["status"=>"success", "html"=>$html];

    }

    static function unset(Request $req) {

        $turno_produccion_id = $req->input('turno_produccion_id');
        $produccion = TurnoProduccionModel::find($turno_produccion_id);

        \Log::debug($produccion);

        if ($produccion) {
            $produccion->nulo_estado = 1;
            $produccion->nulo_registro_fecha = date('Y-m-d H:i:s');
            $produccion->nulo_usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
            $produccion->save();
        } else {
            return ["status"=>"error", "msg"=>"Invocación inconsistente."];
        }

        return ["status"=>"success", "temporero_id"=>$produccion->temporero_id];

    }

}

