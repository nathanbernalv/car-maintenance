<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\PresupuestoImagenModel;
use App\Models\RecepcionCheckImagenModel;
use App\Models\PresupuestoItemImagenModel;

class FileController extends Controller
{

    static function getFile($entidad, $id, Request $req) {

        $file_tmp_name = date("Ymd_His");
        $files = [];

        if ($_FILES["file"]["tmp_name"] && copy($_FILES["file"]["tmp_name"], env('HOME_APP').'storage/tmp/'.$file_tmp_name)) {

            if (isset($_SESSION[$entidad."_tmp_files"])) {
                $files = $_SESSION[$entidad."_tmp_files"];
            }

            $files[] = $file_tmp_name;
            $_SESSION[$entidad."_tmp_files"] = $files;

            \Log::debug($files);

            return ["status"=>"success", "msg"=>json_encode($files)];

        } else {

            return ["status"=>"error", "msg"=>"Se ha producido un error al intentar procesar el archivo"];

        }

    }

    static function getFileListEdit(Request $req) {
    }

    static function getFileList($entidad, Request $req) {

        \Log::debug('Cargando imágenes ['.$entidad.']'.$req->input('recepcionId'));

        $recepcion_id = $req->input('recepcionId');

        $files = [];
        $comments = [];
        $html = '';

        if (isset($_SESSION[$entidad."_tmp_files"])) {
            $files = $_SESSION[$entidad."_tmp_files"];
        }
    
        if (isset($_SESSION[$entidad."_tmp_comments"])) {
            $comments = $_SESSION[$entidad."_tmp_comments"];
        }

        foreach($files as $k=>$f) {

            if ($entidad == 'recepcion') {

                $html.='
                    <tr>
                        <td>
                            <img src="'.asset('tmp').'/'.$f.'" width="100%" style="border: 1px solid #DBDFD7;" '.($recepcion_id?'data-id="'.$recepcion_id.'" ':'').' />
                            <button type="button" class="btn btn-sm btn-danger" onclick="removeFile(\''.$entidad.'\', \''.$k.'\', \'checklist-img\');">
                                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="m376-300 104-104 104 104 56-56-104-104 104-104-56-56-104 104-104-104-56 56 104 104-104 104 56 56Zm-96 180q-33 0-56.5-23.5T200-200v-520h-40v-80h200v-40h240v40h200v80h-40v520q0 33-23.5 56.5T680-120H280Zm400-600H280v520h400v-520Zm-400 0v520-520Z"/></svg> Remover
                            </button><br>
                        </td>
                        <td style="vertical-align: top;">
                                <div id="observacion_div_'.$k.'" '.(!isset($comments[$k])?'style="display:none; cursor:pointer"':'').' onclick="editImagenComentario(\''.$k.'\')">'.(isset($comments[$k])?$comments[$k]:'S/O').'</div>
                                <div id="imagen_comentario_'.$k.'" '.(isset($comments[$k])?'style="display:none"':'').'>
                                    <textarea id="observacion_'.$k.'" class="form-control" style="min-height:200px; height: auto;" rows="5" onfocus="this.select();"></textarea>
                                    <button type="button" class="btn btn-sm btn-default pull-right" onclick="undoImagenComentario(\''.$k.'\');"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="m336-280 144-144 144 144 56-56-144-144 144-144-56-56-144 144-144-144-56 56 144 144-144 144 56 56ZM480-80q-83 0-156-31.5T197-197q-54-54-85.5-127T80-480q0-83 31.5-156T197-763q54-54 127-85.5T480-880q83 0 156 31.5T763-763q54 54 85.5 127T880-480q0 83-31.5 156T763-197q-54 54-127 85.5T480-80Zm0-80q134 0 227-93t93-227q0-134-93-227t-227-93q-134 0-227 93t-93 227q0 134 93 227t227 93Zm0-320Z"/></svg> Cancelar</button>
                                    <button type="button" class="btn btn-sm btn-success pull-right" onclick="setImagenComentario(\''.$entidad.'\', \''.$k.'\');"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="M840-680v480q0 33-23.5 56.5T760-120H200q-33 0-56.5-23.5T120-200v-560q0-33 23.5-56.5T200-840h480l160 160Zm-80 34L646-760H200v560h560v-446ZM480-240q50 0 85-35t35-85q0-50-35-85t-85-35q-50 0-85 35t-35 85q0 50 35 85t85 35ZM240-560h360v-160H240v160Zm-40-86v446-560 114Z"/></svg> Guardar</button>
                                </div>
                        </td>
                    </tr>';

            } elseif ($entidad == 'presupuesto') {

                $html.='
                    <tr>
                        <td>
                            <img src="'.asset('tmp').'/'.$f.'" width="100%" style="border: 1px solid #DBDFD7;" />
                            <button type="button" class="btn btn-sm btn-danger" onclick="removeFile(\''.$entidad.'\', \''.$k.'\', \'checklist-img\');">
                                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="m376-300 104-104 104 104 56-56-104-104 104-104-56-56-104 104-104-104-56 56 104 104-104 104 56 56Zm-96 180q-33 0-56.5-23.5T200-200v-520h-40v-80h200v-40h240v40h200v80h-40v520q0 33-23.5 56.5T680-120H280Zm400-600H280v520h400v-520Zm-400 0v520-520Z"/></svg> Remover
                            </button><br>
                        </td>
                    </tr>';

            }

            copy(env('HOME_APP')."storage/tmp/".$f, env('HOME_APP')."public/tmp/".$f);

        }

        if (count($files) == 0) {

            $html='
                <tr>
                    <td colspan="2"><b><i>No hay observaciones</i><b></td>
                </tr>';

        }

        return $html;//[ "status"=>"success", "files"=>$files ];

    }

    static function removeFile($entidad, $index, Request $req) {

        $files = [];
        $comments = [];

        if (isset($_SESSION[$entidad."_tmp_files"])) {
            $files = $_SESSION[$entidad."_tmp_files"];
            $comments = $_SESSION[$entidad."_tmp_comments"];
        }

        if (isset($files[$index])) {
            unset($files[$index]);
            unset($comments[$index]);
            
            $_SESSION[$entidad."_tmp_files"] = $files;
            $_SESSION[$entidad."_tmp_comments"] = $comments;

            return ['status' => "success"];

        } else {

            return ['status' => "error", 'msg' => "Invocación inconsistente."];

        }

    }

    static function setFileComentario($entidad, $itemId, Request $req) {

        $comments = [];

        if (!isset($_SESSION[$entidad."_tmp_files"][$itemId])) {
            return ["status"=>"error", "msg"=>"Invocación inconsistente."];
        }

        $comentario = $req->input("comentario");

        if (isset($_SESSION[$entidad."_tmp_comments"])) {
            $comments = $_SESSION[$entidad."_tmp_comments"];
        }

        $comments[$itemId] = trim($comentario);
        $_SESSION[$entidad."_tmp_comments"] = $comments;

        return ["status"=>"success", "comentario"=>$comentario];

    }

    static function getPresupuestoImg($presupuesto_id, Request $req) {

        $imagen = PresupuestoImagenModel::where('presupuesto_id', '=', $presupuesto_id)->get();
        $c = 1;
        $html = '';

        foreach($imagen as $i) {
            $file_name = date('YmdHis').'_'.$c++;
            $file_name_uri = env('HOME_APP').'public/tmp/'.$file_name;
            $img = file_put_contents($file_name_uri, $i->archivo);
            $html.='
                <tr>
                    <td>
                        <div style="position:relative">
                            <img class="responsive-img" src="'.asset('tmp/'.$file_name).'" width="60%" style="border-image:13px; border-inline-color:red;">
                            <div class="btn btn-danger btn-sm" style="position:absolute; top:10px; left:10px; cursor: pointer; border:1px" onclick="if (!confirm(\'¿Está seguro de eliminar la imágen?\')) { return false; } removePresupuestoImg(\''.$i->presupuesto_imagen_id.'\');" alt="Quitar imagen">
                                <div><i border="0"  class="fa fa-trash" width="300" height="300"/> Borrar</div>
                            </div>
                        </div>
                    </td>
                </tr>';
        }

        return ['status'=>'success', 'html'=>$html];

    }

    static function setRecepcionCheckImg(Request $req) {

        if (!isset($_SESSION["recepcion_edit_id"]) || $req->input('recepcion_id') != $_SESSION["recepcion_edit_id"]) {
            return ['status'=>'closed', 'msg'=>'La sesión del usuario ha finalizado.'];
        }

        \Log::debug('Recepcion de sesión '.$_SESSION["recepcion_edit_id"]);
        \Log::debug('Recepcion ID '.$req->input('recepcion_id'));
        \Log::debug('Servicio ID '.$req->input('servicio_id'));
        \Log::debug('Recepcion check ID '.$req->input('recepcion_check_id'));

        $servicio_id = $req->input('servicio_id');
        $recepcion_id = $req->input('recepcion_id');
        $recepcion_check_id = $req->input('recepcion_check_id');

        $file_tmp_name = date("Ymd_His");
        $files = [];

        if ($_FILES["file"]["tmp_name"] && copy($_FILES["file"]["tmp_name"], env('HOME_APP').'storage/tmp/'.$file_tmp_name)) {

            $imagen = new RecepcionCheckImagenModel();    
            $imagen->recepcion_id = $recepcion_id;
            $imagen->recepcion_item_id = $recepcion_check_id;
            $imagen->servicio_id = $servicio_id;
            $imagen->archivo_contenido = file_get_contents(env('HOME_APP').'storage/tmp/'.$file_tmp_name);
            $imagen->observacion = null;
            $imagen->registro_fecha = date('Y-m-d H:i:s');
            $imagen->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
            if ($imagen->save()) {
                return ["status"=>"success"];
            }   
            
            return ["status"=>"error", "msg"=>"Se ha producido un error al intentar adjuntar imágen (1)."];

        } else {

            return ["status"=>"error", "msg"=>"Se ha producido un error al intentar procesar el archivo (2)."];

        }


    }

    static function setPresupuestoItemImg(Request $req) {

        \Log::debug("Item id ".$req->input('presupuesto_item_id'));

        $presupuesto_item_id = $req->input('presupuesto_item_id');

        $file_tmp_name = date("Ymd_His");
        $files = [];

        if ($_FILES["file"]["tmp_name"] && copy($_FILES["file"]["tmp_name"], env('HOME_APP').'storage/tmp/'.$file_tmp_name)) {

            $imagen = new PresupuestoItemImagenModel();    
            $imagen->presupuesto_item_id = $presupuesto_item_id;
            $imagen->contenido = file_get_contents(env('HOME_APP').'storage/tmp/'.$file_tmp_name);
            $imagen->registro_fecha = date('Y-m-d H:i:s');
            $imagen->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
            if ($imagen->save()) {
                return ["status"=>"success"];
            }   
            
            return ["status"=>"error", "msg"=>"Se ha producido un error al intentar adjuntar imágen (1)."];

        } else {

            return ["status"=>"error", "msg"=>"Se ha producido un error al intentar procesar el archivo (2)."];

        }


    }

}
