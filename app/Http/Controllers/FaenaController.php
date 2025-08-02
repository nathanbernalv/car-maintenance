<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

use App\Models\UsuarioModel;
use App\Models\FaenaModel;
use App\Models\FaenaTurnoModel;
use App\Models\FaenaParametroModel;
use App\Models\FaenaSupervisorModel;
use App\Models\FaenaGastoModel;
use App\Models\PersonaModel;
use App\Models\ComunaModel;
use App\Models\MandanteModel;
use App\Models\TurnoProduccionModel;
use App\Models\TemporeroModel;
use App\Models\ParametroModel;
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

            $parametro = new FaenaParametroModel();
            $parametro->faena_id = $faena->faena_id;
            $parametro->recoleccion_unitaria_medida = $faenaIn->comision_unidad_medida;
            $parametro->recoleccion_valor_medida = $faenaIn->comision_valor;
            $parametro->produccion_unitaria_medida = $faenaIn->produccion_unidad_medida;
            $parametro->produccion_valor_medida = $faenaIn->produccion_valor;
            $parametro->registro_fecha = date('Y-m-d H:i:s');
            $parametro->usuario_id = $usuario->usuario_id;

            return ["status"=>"success", "faena_status"=>"success", "parametros"=>$parametro->save()];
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
        $parametro = FaenaParametroModel::where("faena_id", "=", $faena_id)->orderBy("registro_fecha", "asc")->get()->first();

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

                    ge_faena_parametro.produccion_unitaria_medida produccion_unitaria_medida,
                    ge_faena_parametro.produccion_valor_medida produccion_valor_medida,
                    ge_faena_parametro.recoleccion_unitaria_medida recoleccion_unitaria_medida,
                    ge_faena_parametro.recoleccion_valor_medida recoleccion_valor_medida,

                    eg_comuna.region_id region_id')
                ->leftJoin("carmaint_manager.ge_faena_parametro", "ge_faena_parametro.faena_id", 'ge_faena.faena_id')
                ->join("carmaint.eg_comuna", "eg_comuna.comuna_id", 'ge_faena.comuna_id')
                ->where("ge_faena.faena_id", "=", $faena_id)
                ->get();

        $faena->parametro = $parametro;

        return ["status"=>"success", "faena"=>(count($faena)?$faena[0]:[])];

    }

    static function getFaenaSupervisor($faena_id) {

        \Log::debug("Faena ".$faena_id);
        $supervisor =
            FaenaSupervisorModel::
                selectRaw("
                    ge_faena_supervisor.faena_supervisor_id faena_supervisor_id,
                    ge_faena_supervisor.vigencia vigencia,
                    au_usuario.usuario_id usuario_id,
                    pe_persona.nombres nombres,
                    pe_persona.paterno paterno,
                    pe_persona.materno materno
                ")
                ->leftJoin("carmaint_authorization.au_usuario", "ge_faena_supervisor.supervisor_usuario_id", "au_usuario.usuario_id")
                ->leftJoin("carmaint_person.pe_persona", "au_usuario.persona_id", "pe_persona.persona_id")
                ->where("ge_faena_supervisor.faena_id", "=", $faena_id)
                ->where("ge_faena_supervisor.vigencia", "=", 1)
                ->orderBy("ge_faena_supervisor.registro_fecha", "asc")
                ->get();

        $html='';

        \Log::debug($supervisor);

        foreach($supervisor as $s) {
            $html.='
                <tr '.(!$s->vigencia?'style="text-decoration:line-through;"':'').'>
                    <td>#'.$s->faena_supervisor_id.'</td>
                    <td>'.$s->nombres.'</td>
                    <td>'.$s->paterno.'</td>
                    <td>'.$s->materno.'</td>
                    <td>
                        <button type="button" class="btn btn-sm btn-danger" onclick="if (confirm(\'Desea desvincular el supervisor seleccionado?\')) unsetFaenaSupervisor(\''.$s->faena_supervisor_id.'\')"><i class="fa fa-trash"></i></button>
                    </td>
                </tr>';
        }

        return ["status"=>"success", "html"=>$html];

    }

    static function getFaenaList() {

        $faena = FaenaModel::all();
        $faenaObj = ["data"=>[]];
        foreach ($faena as $f) {

            $usuario = UsuarioModel::find($f->usuario_id);
            $persona = PersonaModel::find($usuario->persona_id);
            $comuna = ComunaModel::find($f->comuna_id);
            $mandante = MandanteModel::find($f->mandante_id);

            $parametro =
                FaenaParametroModel::
                    where('faena_id', '=', $f->faena_id)
                    ->orderBy('registro_fecha', 'desc')
                    ->get()->first();
            $parametro_label =
                ($parametro)?'
                <span class="text text-primary">
                    Recolección <b>$'.$parametro->recoleccion_valor_medida.'/'.$parametro->recoleccion_unitaria_medida.'</b><br>
                    Comisi&oacute;n <b>$'.$parametro->produccion_valor_medida.'/'.$parametro->produccion_unitaria_medida.'</b><br>
                <span>':
                '<span class="text text-warning"><i class="fa fa-warning"></i> Pendientes de configurados.</span>';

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

        \Log::debug("Faena id ".$req->input('faena_id'));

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
        $turno->registro_fecha = date("Y-m-d H:i:s");
        $turno->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));

        if ($turno->save()) {
            return ["status"=>"success", "faena_turno_id"=>$turno->faena_turno_id];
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
                ->join("carmaint_person.pe_persona", "pe_persona.persona_id", "ge_temporero.persona_id")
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
                        <table>
                            <tr>
                                <td width="1%">
                                    <button title="Agregar" id="btn_produccion_desactivar_'.$t->temporero_id.'" type="button" class="btn btn-success btn-sm" onclick="setProduccionDesactivar('.$t->temporero_id.')" style="display:'.(count($produccion)?'none':'block').'" '.(count($produccion)?'disabled':'').'><i class="material-icons">add</i></button>
                                    <button title="Confirmar" id="btn_produccion_activar_'.$t->temporero_id.'" type="button" class="btn btn-warning btn-sm" onclick="setProduccionActivar('.$t->temporero_id.')" style="display:'.(count($produccion)?'block':'none').'" '.(count($produccion)?'':'disabled').'><i class="material-icons">shopping_basket</i></button>
                                </td>
                                <td width="1%"><button title="Entregas" id="btn_produccion_historia_'.$t->temporero_id.'" type="button" class="btn btn-info btn-sm" onclick="showProduccionHistoria('.$t->temporero_id.', $(\'#faenaId\').val());" ><i class="material-icons">event</i></button></td>
                            </tr>
                        </table>
                        <input type="hidden" id="produccion_'.$t->temporero_id.'_id" name="produccion_'.$t->temporero_id.'_id" value="">
                    </td>
                </tr>';

                if (!count($produccion)) {
                    $temporero_list[] = $t->temporero_id;
                }

        }

        return ["status"=>"success", "html"=>$html, "temporero"=>$temporero_list];

    }

    static function genFaenaUltima(Request $req) {

        $faena_id = $req->input("faena_id");
        \Log::debug("Faena destino ".$faena_id);
        $faena = FaenaModel::find($faena_id);
        if (!$faena_id || !$faena) {
            return ["status"=>"error", "msg"=>"Invocación inconsistente."];
        }

        $faena_turnos = FaenaTurnoModel::where("faena_id", "=", $faena_id)->orderBy("registro_fecha", "desc")->get();

        \Log::debug("Faena_id ".$faena_id);
        \Log::debug("Faenas ".count($faena_turnos));
        \Log::debug($faena_turnos);

        \Log::debug("Turnos ".count($faena_turnos));
        if (count($faena_turnos)<2) {
            return ["status"=>"error", "msg"=>"La faena seleccionada solo cuenta con el turno actual."];
        }

        $temporero = [];
        $faena_count = 1;
        \Log::debug("Revisando temporeros");
        while(!count($temporero) && $faena_count < count($faena_turnos)) {
            $temporero = TemporeroModel::where("faena_turno_id", "=", $faena_turnos[$faena_count++]->faena_turno_id)->get();
            \Log::debug("Cantidad de temporerores ".count($temporero));
        }

        \Log::debug("Cantidad de temporerores ".count($temporero));
        if (!count($temporero)) {
            return ["status"=>"error", "msg"=>"No fué posible recuperar asistencia anterior."];
        }

        \Log::debug("Replicando Temporeros [".$faena_turnos[0]->faena_turno_id."] ".count($temporero));

        foreach($temporero as $t) {

            \Log::debug("Replicando temporero ".$t->temporero_id);

            $temporero_tmp = new TemporeroModel();
            $temporero_tmp->faena_id = $faena_id;
            $temporero_tmp->faena_turno_id = $faena_turnos[0]->faena_turno_id;
            $temporero_tmp->persona_id = $t->persona_id;
            $temporero_tmp->registro_fecha = date("Y-m-d H:i:s");
            $temporero_tmp->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
            $temporero_tmp->vigencia = 1;
            $temporero_tmp->save();

            \Log::debug("Nuevo temporero ".$temporero_tmp->temporero_id);

        }
        
        $temporero_new = TemporeroModel::where("faena_turno_id", "=", $faena_turnos[0]->faena_turno_id)->get();

        if (count($temporero_new) == count($temporero)) {
            return ["status"=>"success"];
        } else {
            return ["status"=>"error", "msg"=>"Se ha producido un error al intentar replicar asistencia anterior."];
        }

    }

    static function searchSupevisor(Request $req) {

        \Log::debug("Turno ".$req->input('faena_id'));
        \Log::debug("Txt ".$req->input('txt'));

        $txt = strtolower($req->input("txt"));

        $sql = "
            SELECT
                p.persona_id persona_id,
                p.nombres nombres,
                p.paterno paterno,
                p.materno materno
            FROM 
                carmaint_person.pe_persona p
            LEFT JOIN
                carmaint_authorization.au_usuario u
                ON
                    p.persona_id = u.persona_id
            LEFT JOIN
                carmaint_manager.ge_faena_supervisor s on u.usuario_id = s.supervisor_usuario_id
            WHERE
                s.faena_supervisor_id IS NULL AND
                (p.nombres LIKE '%".$txt."%' OR
                p.paterno LIKE '%".$txt."%' OR
                p.materno LIKE '%".$txt."%')";

        $persona = DB::select($sql);
        \Log::debug($persona);
        $html='';
        foreach($persona as $p) {

            $html.='
                <tr>
                    <td>'.$p->nombres.'</td>
                    <td>'.$p->paterno.'</td>
                    <td>'.$p->materno.'</td>
                    <td>
                        <button type="button" class="btn btn-sn btn-success" onclick="addFaenaSupervisor(\''.$p->persona_id.'\');" ><i class="material-icons">add</i></button>
                    </td>
                </tr>';

        }

        return ["html"=>$html];

    }

    static function setFaenaSupervisor(Request $req) {

        $faena_id = $req->input("faena_id");
        $persona_id = $req->input("persona_id");

        \Log::debug('faena id '.$faena_id);

        $usuario = UsuarioModel::where("persona_id", "=", $persona_id)->get()->first();

        \Log::debug("Usuario ".($usuario == null?"NULO":$usuario->usuario_id));

        if ($usuario) {

            $supervisor = new FaenaSupervisorModel();
            $supervisor->faena_id = $faena_id;
            $supervisor->supervisor_usuario_id = $usuario->usuario_id;
            $supervisor->registro_fecha = date("Y-m-d H:i:s");
            $supervisor->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
            $supervisor->vigencia = 1;
            $supervisor->save();

        } else {

            $nombres = explode(' ', trim(PersonaModel::find($persona_id)->nombres));
            $paterno = explode(' ', trim(PersonaModel::find($persona_id)->paterno));
            $alias = $nombres[0]."_".$paterno[0];
            $usuario = new UsuarioModel();
            $usuario->persona_id = $persona_id;
            $usuario->alias = strtolower(trim($alias))."@carmaint.cl";
            $usuario->contrasena = '12';
            $usuario->fecha_modificacion = date("Y-m-d H:i:s");
            $usuario->vigencia = 1;
            $usuario->save();

            \Log::debug("Nuevo usuario ".$usuario->usuario_id." ".$usuario->usuario_id);

        }

        return ["status"=>"success", "msg"=>""];

    }

    static function unsetFaenaSupervisor($supervisor_id) {

        $supervisor = FaenaSupervisorModel::find($supervisor_id);
        if ($supervisor->delete()) {
            return [ "status" => "success" ];
        } else {
            return [ "status" => "error", "msg" => "Se ha producido un problema al intentar eliminar el supervisor." ];
        }

    }

    static function getGastoList($faena_id) {

        $html = '';
        $turno = FaenaTurnoModel::where('faena_id', '=', $faena_id)->get();
        $turno_id = [];

        foreach($turno as $t) {
            $turno_id[] = $t->faena_turno_id;
        }

        $gasto = 
            FaenaGastoModel::
                selectRaw('ge_faena_gasto_tipo.nombre nombre, ge_faena_gasto.valor valor')
                ->join('carmaint_manager.ge_faena_gasto_tipo', 'ge_faena_gasto_tipo.faena_gasto_tipo_id', 'ge_faena_gasto.faena_gasto_tipo_id')
                ->whereIn("faena_turno_id", $turno_id)
                ->get();

        foreach($gasto as $g) {
            $html.='
                <tr>
                    <td>'.$g->nombre.'</tr>
                    <td>$'.number_format($g->valor, 0, ',', '.').'</tr>
                </tr>';
        }

        if (!count($gasto)) {
            $html='
                <tr>
                    <td colspan="2"><span class="text text-warning">Turno sin gastos registrados</span></td>
                </tr>';
        }

        return ["status"=>"success", "html"=>$html];

    }

}

