<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\UsuarioModel;
use App\Models\FaenaModel;
use App\Models\PersonaModel;
use App\Models\ComunaModel;
use App\Models\MandanteModel;
use App\Models\TemporeroModel;
use App\Models\DocumentoTipoModel;
use App\Models\PaisModel;

class TemporeroController extends Controller
{
 
    static function unset($temporero_id, Request $req) {

        \Log::debug("Temporero id ".$temporero_id);

        $persona = PersonaModel::find($temporero_id);
        \Log::debug($persona);
        if ($persona) {
            $persona->delete();
            return ["status"=>"success"];
        } else {
            return ["status"=>"error", "msg"=>"Se ha producido un poblema al intentar eliminar el temporero."];
        }

    }

    static function set(Request $req) {

        \Log::debug('Guardando temporero');
        $temporeroIn = form_parser($req->input('temporero'));

        //\Log::debug($temporeroIn->id." ".(isset($_SESSION["edit_temporero_id"])?$_SESSION["edit_temporero_id"]:'NS')." ".($temporeroIn->id != $_SESSION["edit_temporero_id"]));
        
        if ($temporeroIn->id && isset($_SESSION["edit_temporero_id"]) && $temporeroIn->id != $_SESSION["edit_temporero_id"]) {
            return ["status"=>"error", "msg"=>"Invocación inconsistente."];
        }


        $persona = 
            ($temporeroIn->id?
                PersonaModel::find($temporeroIn->id):
                new PersonaModel()
            );
        
        $persona->nombres = $temporeroIn->nombres;
        $persona->paterno = $temporeroIn->paterno;
        $persona->materno = $temporeroIn->materno;
        $persona->documento_tipo_id = DocumentoTipoModel::get()->first()->documento_tipo_id;
        $persona->documento_id = $temporeroIn->documentoId?$temporeroIn->documentoId:'N/I';
        $persona->nacionalidad_id = isset($temporeroIn->nacionalidadId)?$temporeroIn->nacionalidadId:null;
        $persona->sexo_id = isset($temporeroIn->sexoId)?$temporeroIn->sexoId:null;
        $persona->temporero_flag = 1;
        $persona->fecha_registro = date("Y-m-d H:i:s");
        $persona->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));

        $temporero_set = null;
        \Log::debug("turno id ".$req->input("turno_id"));
        if ($persona->save() && $req->input("turno_id")) {

            $temporero = new TemporeroModel();
            $temporero->faena_id = $req->input('faena_id');
            $temporero->faena_turno_id = $req->input('turno_id');
            $temporero->persona_id = $persona->persona_id;
            $temporero->registro_fecha = date("Y-m-d H:i:s");
            $temporero->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
            $temporero_set = $temporero->save();

        }

        \Log::debug($persona->persona_id);
        \Log::debug($temporero_set);

        if ($persona->persona_id && ($temporero_set || !$req->input("turno_id"))){
            return ["status"=>"success"];
        } else {
            return ["status"=>"error", "msg"=>"Se ha producido un problema al intentar alamcenar el temporero."];
        }
        

    }

    static function getTemporeroFaenaList(Request $req) {

        $faena_id = $req->input("faena_id");
        $turno_id = $req->input("turno_id");
        \Log::debug("Faena ".$faena_id);

        $temporero =
            TemporeroModel::
                where("vigencia", "=", 1)
                ->where("faena_id", "=", $req->input("faena_id"))
                ->where("faena_turno_id", "=", $req->input("turno_id"))
                ->get();
        \Log::debug("Temporeros ".count($temporero));
        $temporeroObj = ["data"=>[]];
        foreach ($temporero as $t) {

            $faena = FaenaModel::find($t->faena_id);
            $persona = PersonaModel::find($t->persona_id);
            $usuario = UsuarioModel::find($t->usuario_id);
            $registroPersona = PersonaModel::find($usuario->persona_id);
            $nacionalidad = $persona->pais_id?PaisModel::find($persona->pais_id):null;
            \Log::debug($nacionalidad);

            $temporeroObj["data"][] = 
                [
                    $t->temporero_id,
                    $persona->nombres,
                    $persona->paterno.' '.$t->materno,
                    $persona->documento_id,
                    ($nacionalidad?$nacionalidad->nombre:'INDETERMINADO'),
                    $t->registro_fecha.'<br>'.$registroPersona->nombres,
                ];

        }
        return json_encode($temporeroObj);
    }

    static function getTemporeroList(Request $req) {

        $temporero = PersonaModel::where('temporero_flag', '=', 1)->get();
        $temporeroObj = ["data"=>[]];

        foreach ($temporero as $t) {

            $usuario = UsuarioModel::find($t->usuario_id);
            $registroPersona = PersonaModel::find($usuario->persona_id);
            $nacionalidad = $t->pais_id?PaisModel::find($t->pais_id):null;

            $temporeroObj["data"][] = 
                [
                    $t->persona_id,
                    $t->nombres,
                    $t->paterno.' '.$t->materno,
                    $t->documento_id,
                    ($nacionalidad?$nacionalidad->nombre:'INDETERMINADO'),
                    $t->registro_fecha.'<br>'.$registroPersona->nombres,
                ];

        }

        return json_encode($temporeroObj);

    }

    static function getTemporero($temporero_id = null) {

        if (!$temporero_id) {
            return ["status"=>"error", "msg"=>"Invocación inconsistente."];
        }

        $temporero = PersonaModel::find($temporero_id);
        $_SESSION["edit_temporero_id"] = $temporero_id;
        if ($temporero) {
            return ["status"=>"success", "temporero"=>$temporero];
        } else {
            return ["status"=>"error", "msg"=>"El temporero no existe."];
        }

    }

    static function searchTemporero(Request $req) {

        \Log::debug("Turno ".$req->input('turno_id'));
        \Log::debug("Txt ".$req->input('txt'));
        $sql = "
            SELECT
                p.persona_id persona_id,
                p.nombres nombres,
                p.paterno paterno,
                p.materno materno,
                t.temporero_id temporero_id
            FROM 
                agroharvest_person.pe_persona p
            LEFT JOIN 
                agroharvest_manager.ge_temporero t ON p.persona_id = t.persona_id
            WHERE
                t.temporero_id IS NULL AND
                (p.nombres LIKE '%".$req->input('txt')."%' OR
                p.paterno LIKE '%".$req->input('txt')."%' OR
                p.materno LIKE '%".$req->input('txt')."%')";

        $temporero = DB::select($sql);
        \Log::debug($temporero);
        $html='';
        foreach($temporero as $t) {
            \Log::debug("T ".$t->temporero_id." ".$t->nombres." ".$t->paterno);
            $html.='
                <tr>
                    <td>'.$t->nombres.'</td>
                    <td>'.$t->paterno.'</td>
                    <td>'.$t->materno.'</td>
                    <td>
                        <button type="button" class="btn btn-sn btn-success" onclick="addTemporeroFaena(\''.$t->persona_id.'\');" ><i class="material-icons">add</i></button>
                    </td>
                </tr>';
        }

        return ["html"=>$html];

    }

    function setTemporeroFaena(Request $req) {

        \Log::debug("Turno ".$req->input("turno_id")." / ".$req->input("faena_id"));

        $temporero = new TemporeroModel();

        $temporero->faena_id = $req->input("faena_id");
        $temporero->faena_turno_id = $req->input("turno_id");
        $temporero->persona_id = $req->input("persona_id");
        $temporero->registro_fecha = date("Y-m-d H:i:s");
        $temporero->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));

        if ($temporero->save()) {
            return ["status"=>"success"];
        } else {
            return ["status"=>"error", "msg"=>"Se ha producido un error al intentar registrar la asistencia del temporero."];
        }

    }

    static function unsetTemporeroFaena(Request $req) {

        $temporero =
            TemporeroModel::find($req->input("temporero_id"));
        
        if ($temporero) {
            $temporero->delete();
            return ["status"=>"success"];
        } else {
            return ["status"=>"error", "msg"=>"Se ha producido un error al intentar registrar la asistencia del temporero."];
        }

    }

    static function getTemporeroProduccionList(Request $req) {

        $faena_id = $req->input("faena_id");
        $turno_id = $req->input("turno_id");
        \Log::debug("Faena ".$faena_id);

        $temporero =
            TemporeroModel::
                where("vigencia", "=", 1)
                ->where("faena_id", "=", $req->input("faena_id"))
                ->where("faena_turno_id", "=", $req->input("turno_id"))
                ->get();
        \Log::debug("Temporeros ".count($temporero));
        $temporeroObj = ["data"=>[]];
        foreach ($temporero as $t) {

            $faena = FaenaModel::find($t->faena_id);
            $persona = PersonaModel::find($t->persona_id);
            $usuario = UsuarioModel::find($t->usuario_id);
            $registroPersona = PersonaModel::find($usuario->persona_id);
            $nacionalidad = $persona->pais_id?PaisModel::find($persona->pais_id):null;
            \Log::debug($nacionalidad);

            $temporeroObj["data"][] = 
                [
                    $t->temporero_id,
                    $persona->nombres,
                    $persona->paterno.' '.$t->materno,
                    $persona->documento_id,
                    ($nacionalidad?$nacionalidad->nombre:'INDETERMINADO'),
                    $t->registro_fecha.'<br>'.$registroPersona->nombres,
                ];

        }
        return json_encode($temporeroObj);
    
    }

}

