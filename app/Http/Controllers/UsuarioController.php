<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\UsuarioModel;
use App\Models\FaenaModel;
use App\Models\FaenaSupervisorModel;
use App\Models\PersonaModel;
use App\Models\DocumentoTipoModel;

class UsuarioController extends Controller
{
    
    static function set(Request $req) {

        $usuario_id = $req->input("usuario_id");

        $usuarioIn = form_parser($req->input('usuario'));
        $faena_ids = $req->input("faena_ids");

        \Log::debug($faena_ids);

        $usuarioNew = new UsuarioModel();
        $persona = new PersonaModel();

        if (!$usuario_id) {
            $usuarioCheck = UsuarioModel::where("alias", "=", trim($usuarioIn->alias))->get();
            if (count($usuarioCheck)) {
                return ["status"=>"error", "msg"=>"El alias utilizado ya se encuentra en uso."];
            }
        } else {
            // Si se cuenta con ID de usaurio, se recupera usuario y persona.
            $usuarioNew = UsuarioModel::find($usuario_id);
            $persona = PersonaModel::find($usuario->persona_id);
        }

        $persona->nombres = $usuarioIn->nombres;
        $persona->paterno = $usuarioIn->paterno;
        $persona->materno = $usuarioIn->materno;
        $persona->documento_tipo_id = DocumentoTipoModel::all()->first()->documento_tipo_id;
        $persona->documento_id = ($usuarioIn->documentoId?$usuarioIn->documentoId:"S/D");
        $persona->sexo_id = $usuarioIn->sexoId;
        $persona->nacionalidad_id = $usuarioIn->nacionalidadId;
        $persona->fecha_registro = date('Y-m-d H:i:s');
        $persona->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
        $persona->save();

        $usuarioNew->persona_id = $persona->persona_id;
        $usuarioNew->alias = $usuarioIn->alias;
        \Log::debug("env('PASSWORD_DEFAULT') ".env('PASSWORD_DEFAULT'));
        $usuarioNew->contrasena = encode(env('PASSWORD_DEFAULT'), env('AGRO_KEY')); // 123$agro
        $usuarioNew->fecha_modificacion = now();
        $usuarioNew->vigencia = 1;
        $usuarioNew->save();
        
        if ($usuario_id) {
            // Limpiando asignaciones anteriores
            $unsetSupervisor = FaenaSupervisorModel::where('supervisor_usuario_id', '=', $usuario_id)->delete();
        }

        foreach($faena_ids as $f) {

            \Log::debug($f);

            $supervisor = new FaenaSupervisorModel();
            $supervisor->faena_id = $f;
            $supervisor->supervisor_usuario_id = $usuarioNew->usuario_id;
            $supervisor->registro_fecha = date("Y-m-d H:i:s");
            $supervisor->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
            $supervisor->vigencia = 1;
            $supervisor->save();

        }

        return ["status"=>"success"];
    }

    static function getList() {

        $usuarioObj = ["data"=>[]];

        $usuario = UsuarioModel::all();

        foreach ($usuario as $u) {

            $persona = PersonaModel::find($u->persona_id);
            $nacionalidad = $persona->pais_id?PaisModel::find($persona->pais_id):null;
            \Log::debug($nacionalidad);

            $supervisor = FaenaSupervisorModel::where("supervisor_usuario_id", "=", $u->usuario_id)->get();
            $faenas = [];
            foreach($supervisor as $s) {
                $faenaItem = FaenaModel::find($s->faena_id);
                $faenas[] = $faenaItem->nombre;
            }

            $usuarioObj["data"][] = 
                [
                    $u->usuario_id,
                    $u->alias,
                    $persona->nombres.' '.$persona->paterno.' '.$persona->materno,
                    $persona->documento_id,
                    ($nacionalidad?$nacionalidad->nombre:'INDETERMINADO'),
                    '<span class="text text-info">Supervisor/Fichero</span>',
                    (count($faenas)?'<span class="material-icons">agriculture</span> ':'<span class="badge badge-warning">S/F</span>').implode('<br><span class="material-icons">agriculture</span> ', $faenas),
                ];

        }
        \Log::debug($usuarioObj);

        return json_encode($usuarioObj);

    }

    static function get($usuario_id) {

        $usuario = UsuarioModel::find($usuario_id);
        $persona = PersonaModel::find($usuario->persona_id);
        $usuario->persona = $persona;
        $supervisor = FaenaSupervisorModel::where("supervisor_usuario_id", "=", $usuario_id)->get();
        $usuario->supervisor = $supervisor;

        return ["status"=>"success", "usuario"=>$usuario];

    }

    static function getUsuarioAsignar(Request $req) {

        $text = $req->input('txt');
        $recepcion_id = $req->input('recepcionId');

        if (!trim($text)) {
            return ["status"=>"success", "html"=>""];
        }

        $usuario =
            PersonaModel::
                whereRaw("TRIM(UPPER(nombres)) LIKE  '%".$text."%' OR TRIM(UPPER(paterno)) LIKE '%".$text."%' OR TRIM(UPPER(materno)) LIKE '%".$text."%'")
                ->join('carmaint_authorization.au_usuario', 'pe_persona.persona_id', 'au_usuario.persona_id')
                ->get();

        $html = '';

        foreach($usuario as $u) {
            $html.='
                <tr>
                    <td>'.$u->nombres.'</td>
                    <td>'.$u->paterno.'</td>
                    <td>'.$u->materno.'</td>
                    <td>
                        <button type="button" class="btn btn-success" onclick="setRecepcionResponsable(\''.$recepcion_id.'\', \''.$u->usuario_id.'\');" ><i class="fa fa-plus"></i></button>
                    </td>
                </tr>';
        }

        return ['status'=>'success', 'html'=>$html];

    }

}

