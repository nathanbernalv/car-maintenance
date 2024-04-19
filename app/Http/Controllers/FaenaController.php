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
use App\Models\ParametroValorModel;

class FaenaController extends Controller
{
    
    static function set(Request $req) {

        \Log::debug("Faena ".$req->input("faena_id"));
        $faena_id = (int)$req->input("faena_id");
        \Log::debug("Faena ".$req->input("faena_id")." -> ".$faena_id);

        $faenaIn = form_parser($req->input('faena'));
        $usuario = UsuarioModel::find(decode($_SESSION["user_session"], env('AGRO_KEY')));

        $faena = new FaenaModel();
        if ($faena_id) {
            $faena = FaenaModel::find($faena_id);
        }

        $faena->mandante_id = $faenaIn->mandanteId;
        $faena->comuna_id = $faenaIn->comunaId;
        $faena->aclaratoria = $faenaIn->aclaratoria;
        $faena->nombre = $faenaIn->nombre;
        $faena->descripcion = $faenaIn->descripcion;
        $faena->registro_fecha = now();
        $faena->usuario_id = $usuario->usuario_id;
        if ($faena->save()){
            return ["status"=>"success"];
        } else {
            return ["status"=>"error", "msg"=>"Se ha producido un problema al intentar alamcenar la faena."];
        }
        

    }

    static function unset($faena_id) {

        $faena = FaenaModel::find($faena_id);
        if ($faena) {
            try {
                $faena->delete();
            } catch (\Illuminate\Database\QueryException $ex) {
                return ["status"=>"error", "msg"=>"La faena que intenta eliminar cuenta con turno(s) vinculado(s)."];
            }
            return ["status"=>"success"];
        } else {
            return ["status"=>"error", "msg"=>"Se ha producido un problema al intentar eliminar la faena seleccionada."];
        }
    }


    static function getFaena($faena_id) {

        \Log::debug("Faena ".$faena_id);

        $faena = 
            FaenaModel::
                selectRaw('
                    ge_faena.faena_id faena_id,
                    ge_faena.mandante_id mandante_id,
                    ge_faena.comuna_id comuna_id,
                    ge_faena.inicio_fecha inicio_fecha,
                    ge_faena.termino_fecha termino_fecha,
                    ge_faena.aclaratoria aclaratoria,
                    ge_faena.nombre nombre,
                    ge_faena.descripcion descripcion,
                    ge_faena.registro_fecha registro_fecha,
                    ge_faena.usuario_id usuario_id,
                    ge_faena.vigencia vigencia,
                    eg_comuna.region_id region_id')
                ->join("agroharvest.eg_comuna", "eg_comuna.comuna_id", 'ge_faena.comuna_id')
                ->where("ge_faena.faena_id", "=", $faena_id)
                ->get();

        return ["status"=>"success", "faena"=>(count($faena)?$faena[0]:[])];

    }

    static function getFaenaList() {

        $faena = FaenaModel::all();
        $faenaObj = ["data"=>[]];
        foreach ($faena as $f) {

            $usuario = UsuarioModel::find($f->usuario_id);
            $persona = PersonaModel::find($usuario->persona_id);
            $comuna = ComunaModel::find($f->comuna_id);
            $mandante = MandanteModel::find($f->mandante_id);

            $parametros =
                ParametroValorModel::
                    selectRaw('ge_parametro_valor.valor_txt txt, ge_parametro_valor.valor_num num, ge_parametro.nombre nombre')
                    ->join('agroharvest_manager.ge_parametro', 'ge_parametro.parametro_id', 'ge_parametro_valor.parametro_id')
                    ->where('ge_parametro_valor.faena_id', '=', $f->faena_id)
                    ->where('ge_parametro_valor.vigencia', '=', 1)
                    ->get();
            $params = [];
            foreach ($parametros  as $p ) {
                $params[] = $p->nombre.': <b>'.($p->txt?$p->txt:$p->num).'</b>';
            }
            $parametro_label = '<small>'.implode('<br>', $params).'<small>';

            $faenaObj["data"][] = 
                [
                    $f->faena_id,
                    $f->nombre."<br>".$f->descripcion,
                    $mandante->nombre,
                    $comuna->nombre,
                    $parametro_label,
                ];

        }
        return json_encode($faenaObj);
    }

    static function getTurnoFaena(Request $req) {

        $turno =
            FaenaTurnoModel::
                where('faena_id', '=', $req->input('faena_id'))
                ->whereNull('cierre_fecha')
                ->get();

        if (!count($turno)) {
            return json_encode(["status"=>"error", "msg"=>"La faena seleccionada no cuenta con turno activo."]);
        } else {
            return json_encode([ "status"=>"success", "faena_turno_id"=>$turno[0]->faena_turno_id ]); 
        }

    }

    static function setFaenaTurnoIniciar(Request $req) {

        \Log::debug("Faena ".$req->input('faena_id'));

        $turno = new FaenaTurnoModel();
        $turno->faena_id = $req->input("faena_id");
        $turno->fecha = date("Y-m-d H:i:s");
        $turno->estado_id = 1; // INICIADO
        $turno->observacion = "N/A";
        $turno->registro_fecha = date("Y-m-d");
        $turno->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));

        if ($turno->save()) {
            return ["status"=>"success"];
        } else {
            return ["status"=>"error", "msg"=>"Se ha producido un problema al intentar abrir un nuevo turno."];
        }

    }

    static function setFaenaTurnoFinalizar(Request $req) {

        \Log::debug("Finalizando Faena ".$req->input("faena_id")." / ".$req->input("turno_id"));
        $turno =
            FaenaTurnoModel::
                where('faena_id', '=', $req->input("faena_id"))
                ->whereNull('cierre_fecha')
                ->get();
        \Log::debug(count($turno));
        
        foreach($turno as $k=>$t) {
            \Log::debug($turno);
            $turno[$k]->cierre_fecha = date("Y-m-d");
            $turno[$k]->estado_id = 3; // FINALIZADO
            $turno[$k]->cierre_usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
            $turno[$k]->save();
        }   
        return ["status"=>"success"];

    }

    static function getTurnoFaenaProduccion($faena_id, $turno_id, Request $req) {

        \Log::debug("Faena ".$faena_id." ".$turno_id);

        $temporero = 
            TemporeroModel::
                selectRaw("
                    ge_temporero.temporero_id temporero_id,
                    pe_persona.nombres nombres,
                    pe_persona.paterno paterno,
                    pe_persona.materno materno
                ")
                ->where("faena_id", "=", $faena_id)
                ->where("faena_turno_id", "=", $turno_id)
                ->where("vigencia", "=", 1)
                ->join("agroharvest_person.pe_persona", "pe_persona.persona_id", "ge_temporero.persona_id")
                ->get();

        \Log::debug("Temporeros ".count($temporero));

        $html='';
        $temporero_list = [];
        foreach ($temporero as $t) {

            $produccion =
                TurnoProduccionModel::
                    where('temporero_id', '=', $t->temporero_id)
                    ->where('nulo_estado', '=', 0)
                    ->get();

            $produccion_tarro = 0;
            $produccion_kilo = 0;
            if (count($produccion)) {
                $produccion_tarro = $produccion[0]->produccion_unitaria;
                $produccion_kilo = $produccion[0]->produccion_kilo;
            }

            $html.='
                <tr>
                    <td>'.$t->temporero_id.'</td>
                    <td>'.$t->nombres.'</td>
                    <td>'.$t->paterno.' '.$t->paterno.'</td>
                    <td>
                        <input type="number" id="produccion_tarro_'.$t->temporero_id.'" name="produccion_tarro_'.$t->temporero_id.'" onkeyup="$(\'#produccion_'.$t->temporero_id.'\').val($(this).val()*400);" value="'.$produccion_tarro.'" onfocus="this.select()" '.(count($produccion)?'disabled':'').'>
                    </td>
                    <td>
                        <input type="text" value="$400" readonly>
                    </td>
                    <td>
                        <input type="number" id="produccion_kilo_'.$t->temporero_id.'" name="produccion_kilo_'.$t->temporero_id.'" value="'.$produccion_kilo.'" onfocus="this.select()" '.(count($produccion)?'disabled':'').'>
                    </td>
                    <td>
                        <input type="text" id="produccion_'.$t->temporero_id.'" readonly value="$'.($produccion_tarro*400).'">
                    </td>
                    <td>
                        <button id="btn_produccion_desactivar_'.$t->temporero_id.'" type="button" class="btn btn-success btn-sm" onclick="setProduccionDesactivar('.$t->temporero_id.')" style="display:'.(count($produccion)?'none':'block').'" '.(count($produccion)?'disabled':'').'><i class="material-icons">check</i></button>
                        <button id="btn_produccion_activar_'.$t->temporero_id.'" type="button" class="btn btn-warning btn-sm" onclick="setProduccionActivar('.$t->temporero_id.')" style="display:'.(count($produccion)?'block':'none').'" '.(count($produccion)?'':'disabled').'><i class="material-icons">edit</i></button>
                        <input type="hidden" id="produccion_'.$t->temporero_id.'_id" name="produccion_'.$t->temporero_id.'_id" value="">
                    </td>
                </tr>';

                if (!count($produccion)) {
                    $temporero_list[] = $t->temporero_id;
                }

        }

        return ["status"=>"success", "html"=>$html, "temporero"=>$temporero_list];

    }

    static function getParametroTabla($faena_id = null) {
        $v = [];

        if ($faena_id) {

            $valor =
                ParametroValorModel::join("agroharvest_manager.ge_parametro", "ge_parametro_valor.ge_parametro_id", "ge_parametro.ge_parametro_id")
                    ->where('faena_id', '=', $faena_id)
                    ->where('vigencia', '=', 1)
                    ->get();
            foreach($valor as $v) {
                $v[$v->parametro_id] = [ "num"=>$v->valor_num, "txt"=>$v->valor_num ];
            }

        }

        $html='';

        $parametro = ParametroModel::where("vigencia", "=", 1)->get();

        foreach($parametro as $p) {

            $html.='
                <tr>
                    <td width="70%">'.$p->nombre.'</td>
                    <td>
                        <input type="number" value="'.$v[$p->parametro_id].'" class="form-control" id="param_'.$faena_id.'_'.$p->parametro_id.'">
                    </td>
                </tr>';
        }

        return ["status"=>"success", "html"=>$html];

    }

}

