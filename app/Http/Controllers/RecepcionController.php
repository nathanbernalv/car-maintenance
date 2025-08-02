<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

use \App\Http\Controllers\MenuController;
use \App\Helpers\helpers;

use App\Models\FaenaModel;
use App\Models\ServicioModel;
use App\Models\RecepcionComentarioModel;
use App\Models\RecepcionUsuarioModel;
use App\Models\FabricanteModel;
use App\Models\FabricanteModeloModel;
use App\Models\CombustibleTipoModel;
use App\Models\RecepcionModel;
use App\Models\RecepcionRevisionComentarioModel;
use App\Models\RecepcionCierreTipoModel;
use App\Models\RecepcionImagenModel;
use App\Models\RecepcionEstadoModel;
use App\Models\RecepcionChecklistCategoriaModel;
use App\Models\RecepcionChecklistItemModel;
use App\Models\RecepcionChecklistModel;
use App\Models\RecepcionCheckImagenModel;
use App\Models\RecepcionServicioModel;
use App\Models\MovilCarroceriaModel;
use App\Models\MovilHistorialModel;
use App\Models\MovilModel;
use App\Models\PersonaModel;
use App\Models\PersonaContactoModel;
use App\Models\DocumentoTipoModel;
use App\Models\ZonaModel;
use App\Models\UsuarioModel;
use App\Models\RecepcionChecklistAmbitoModel;
use App\Models\ItemModel;
use App\Models\RecepcionItemModel;
use App\Models\PrecioListaItemModel;
use App\Models\PresupuestoModel;
use App\Models\PresupuestoItemModel;

class RecepcionController extends Controller
{

    function closeOptions($recepcionId, Request $req) {

        $recepcion = RecepcionModel::find($recepcionId);
        \Log::debug("Recepcion ".$recepcion->recepcion_id);
        if (!$recepcion) {
            return ['status'=>"error", 'msg'=>'Invocación inconsistente (1).'];
        }

        $cierre = RecepcionCierreTipoModel::orderby('recepcion_cierre_tipo_id')->get();

        $html = '';
        foreach($cierre as $c) {
            $html.='
                <option value="'.$c->recepcion_cierre_tipo_id.'">'.$c->nombre.'</option>';
        }

        return ['status'=>'success', 'recepcionId'=>$recepcion->recepcion_id, 'cierre_tipo'=>$html];

    }

    function setClose($recepcionId, Request $req) {

        \Log::debug("Recepcion ".$recepcionId);
        \Log::debug("Sanción ".$req->input("sancionId"));

        $sancion_id = $req->input("sancionId");

        $recepcion = RecepcionModel::find($recepcionId);
        if (!$recepcion) {
            return ['status'=>"error", 'msg'=>'Invocación inconsistente (1).'];
        }
        $sancion = RecepcionCierreTipoModel::find($sancion_id);
        if (!$sancion) {
            return ['status'=>"error", 'msg'=>'Invocación inconsistente (2).'];
        }

        $recepcion->recepcion_cierre_tipo_id = $sancion_id;
        $recepcion->recepcion_cierre_registro_fecha = date('Y-m-d H:i:s');
        if ($recepcion->save()) {
            return ['status'=>'success', 'msg'=>'Recepción cerrada con situación:<br><b>'.$sancion->nombre.'</b>'];
        } else {
            return ['status'=>'error', 'msg'=>'Se ha encontrado un problema al intentar sancionar la recepción.'];
        }

    }

    function set(Request $req) {

        \Log::debug("Guardando ");
        $form = (object)form_parser($req->input('form'));

        if (!isset($_SESSION["user_session"])) {
            \Log::debug("Sesion cerrada.");
            return ['status' => 'closed', 'msg' => 'Sesión finalizada.'];
        }

        $dataOut = [];

        \Log::debug(json_encode($form));
        if (!trim($form->patente) ||
            $form->patente == '0' ||
            !trim($form->fabricante) ||
            !trim($form->faena) ||
            !trim($form->rut) ||
            !trim($form->run) ||
            !trim($form->nombre) ||
            !trim($form->razonSocial)) {
            return ['status' => 'error', 'msg' => 'Los campos marcados con asterisco (*) son obligatorios.'];
        }

        $movil = (isset($form->movilId) && $form->movilId?MovilModel::find($form->movilId):new MovilModel());

        $movil->zona_id = ZonaModel::first()->zona_id;
        $movil->movil_tipo_id = null;
        $movil->contrato_tipo_id = null;
        $movil->vin = isset($form->vin)?$form->vin:null;
        $movil->fabricante_modelo_id = (isset($form->modelo) && $form->modelo?$form->modelo:FabricanteModeloModel::first()->fabricante_modelo_id);
        $movil->combustible_tipo_id = (isset($form->combustible) && $form->combustible != '0'?$form->combustible:null);
        $movil->contrato_tipo_id = null;
        $movil->fecha_ingreso = null;
        $movil->anio = (isset($form->anio) && $form->anio?$form->anio:null);
        $movil->cilindrada = (isset($form->cilindrada) && $form->cilindrada?$form->cilindrada:null);
        $movil->movil_carroceria_id = null;
        $movil->codigo = null;
        $movil->fecha_revision_tecnica = null;
        $movil->patente = strtoupper($form->patente);
        $movil->externo_flag = 1;
        $movil->alias_flag = null;
        $movil->fecha_extintor = null;
        $movil->registro_fecha = date('Y-m-d H:i:s');
        $movil->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
        $movil->vigencia = 1;

        $movil_set = $movil->save();

        $persona = new PersonaModel();
        $personaSet = null;
        
        $persona = PersonaModel::whereRaw("TRIM(UPPER(documento_id)) = '".strtoupper(trim($form->rut))."' AND persona_juridica_flag = 0")->get()->first();

        if (!$persona) {

            $persona = new PersonaModel();
            $persona->documento_tipo_id = DocumentoTipoModel::first()->documento_tipo_id;
            $persona->documento_id = $form->rut;
            $persona->persona_juridica_flag = 0;
            $persona->nombres = $form->nombre;
            $persona->paterno = $form->paterno;
            $persona->materno = $form->materno;
            $persona->fecha_registro = date('Y-m-d H:i:s');
            $persona->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
            $personaSet = $persona->save();

            if ($personaSet) {

                $contacto = new PersonaContactoModel();
                $contacto->comuna_id= $form->comuna;
                $contacto->region_id= $form->region;
                $contacto->telefonos= trim($form->telefono);
                $contacto->email = trim($form->email);
                $contacto->fecha_registro= date("Y-m-d H:i:s");
                $contacto->save();

            }

        } else {

            $persona->documento_id = $form->rut;
            $persona->nombres = $form->nombre;
            $persona->paterno = $form->paterno;
            $persona->materno = $form->materno;
            $persona->fecha_registro = date('Y-m-d H:i:s');
            $persona->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
            $personaSet = $persona->save();

        }

        if ($personaSet) {

            $contacto = new PersonaContactoModel();
            $contacto->persona_id = $persona->persona_id;
            $contacto->comuna_id= (isset($form->comuna) && $form->comuna?$form->comuna:null);
            $contacto->region_id= $form->region;
            $contacto->telefonos= trim($form->telefono);
            $contacto->email = trim($form->email);
            $contacto->fecha_registro= date("Y-m-d H:i:s");
            $contacto->save();

        }

        $juridica = new PersonaModel();
        $juridicaSet = null;

        $juridica = PersonaModel::whereRaw("TRIM(UPPER(documento_id)) = '".strtoupper(trim($form->rut))."' AND persona_juridica_flag = 1")->get()->first();
        if (!$juridica) {

            $juridica = new PersonaModel();
            $juridica->documento_tipo_id = DocumentoTipoModel::all()->first()->documento_tipo_id;
            $juridica->documento_id = $form->run;
            $juridica->persona_juridica_flag = 1;
            $juridica->representante_persona_id = $persona->persona_id;
            $juridica->nombres = $form->razonSocial;
            $juridica->fecha_registro = date('Y-m-d H:i:s');
            $juridica->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
            $juridicaSet = $juridica->save();

        }

        if ($juridicaSet) {

            $contacto = new PersonaContactoModel();
            $contacto->persona_id = $juridica->persona_id;
            $contacto->comuna_id= $form->juridicaComuna;
            $contacto->region_id= $form->juridicaRegion;
            $contacto->fecha_registro= date("Y-m-d H:i:s");
            $contacto->save();

        }

        $faena = new FaenaModel();
        $faena->nombre = $form->faena;
        $faena->mandante_persona_id = $juridica->persona_id;
        $faena->registro_fecha = date("Y-m-d H:i:s");
        $faena->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
        $faena->vigencia = 1;
        $faena->save();

        $recepcion = new RecepcionModel();
        $recepcion->recepcion_tipo = isset($form->recepcionTipo);
        $recepcion->recepcion_fecha = date('Y-m-d H:i:s');
        $recepcion->movil_id = $movil->movil_id;
        $recepcion->faena_id = $faena->faena_id;
        $recepcion->equipo = $form->equipo;
        $recepcion->responsable_persona_id = $persona->persona_id;
        $recepcion->mandante_persona_id = $juridica->persona_id;
        $recepcion->recepcion_estado_id = RecepcionEstadoModel::first()->recepcion_estado_id;
        $recepcion->combustible_nivel = (isset($form->combustible_nivel)?$form->combustible_nivel:null);
        $recepcion->aceite_nivel = (isset($form->aceite_nivel)?$form->aceite_nivel:null);
        $recepcion->refrigerante_nivel = (isset($form->refrigerante_nivel)?$form->refrigerante_nivel:null);
        $recepcion->color = $form->color;
        $recepcion->observacion = $form->observacion;
        $recepcion->registro_fecha = date("Y-m-d H:i:s");
        $recepcion->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
        $recepcionSet = $recepcion->save();

        $html = '
            <a href="'.url('/option/work').'">Ir a la bandeja de trabajo</a>';

        if ($recepcionSet) {
            return ['status'=>'success', 'msg'=>'Recepción registrada.<br>'.$html, 'movil_id'=>$movil->movil_id];
        } else {
            return ['status'=>'error', 'msg'=>'Se ha producido un error con el registro.'];
        }

    }

    static function setRecepcion(Request $req) {

        \Log::debug("GUARDANDO Recepcion session ".isset($_SESSION["recepcion_edit_id"])." ".(isset($_SESSION["recepcion_edit_id"])?$_SESSION["recepcion_edit_id"]:'No se encuentra'));

        $form = (object)form_parser($req->input('form'));

        if (!isset($form->patente) || !$form->patente ||
            !isset($form->rut) || !$form->rut ||
            !isset($form->nombre) || !$form->nombre ||
            !isset($form->razonSocial) || !$form->razonSocial) {
            return ["status"=>"error", "msg"=>"Los datos marcados con asterisco (*) son obligatorios."];
        }

        $recepcion_id = null;

        if (isset($_SESSION["recepcion_edit_id"]) && $_SESSION["recepcion_edit_id"]) {
            $recepcion_id = $_SESSION["recepcion_edit_id"];
        }

        $movil = MovilModel::where("patente", "=", trim(strtoupper($form->patente)))->get()->first();
        if (!$movil) {
            $m = new MovilModel();
            $m->patente = $form->patente;
            $m->fabricante_modelo_id = (isset($form->modelo)?$form->modelo:null);
            $m->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
            $m->movil_carroceria_id = MovilCarroceriaModel::all()->first()->movil_carroceria_id;
            $m->save();
            $movil = $m;
        }

        $persona =
            PersonaModel::
                where("documento_id", "=", $form->rut)
                ->where("persona_juridica_flag", "=", 0)
                ->get()->first();

        if (!$persona) {
            $persona = new PersonaModel();
        }

        $persona->documento_id = $form->rut;
        $persona->documento_tipo_id = DocumentoTipoModel::where('nombre', '=', 'INDETERMINADO')->get()->first()->documento_tipo_id;
        $persona->nombres = $form->nombre;
        $persona->paterno = $form->paterno;
        $persona->materno = $form->materno;
        $persona->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
        $persona->save();

        $contacto = new PersonaContactoModel();
        $contacto->persona_id = $persona->persona_id;
        $contacto->telefonos = $form->telefono;
        $contacto->save();

        \Log::debug(__METHOD__." - Mandante ".$form->run);
        $mandante =
            PersonaModel::
                whereRaw("UPPER(TRIM(documento_id)) = '".strtoupper(trim($form->run))."'")
                ->whereRaw("persona_juridica_flag = 1")
                ->get()
                ->first();
        \Log::debug(__METHOD__." - Encontrado: ".(isset($mandante)?$mandante->persona_id." ".$mandante->nombres:'NO'));
                //$mandante = PersonaModel::whereRaw("UPPER(TRIM(nombres)) = '".strtoupper(trim($form->razonSocial))."%'")->get()->first();
        if (!$mandante) {
            \Log::debug('Nuevo mandante '.$form->run);
            $mandante = new PersonaModel();
            $mandante->documento_tipo_id = DocumentoTipoModel::all()->first()->documento_tipo_id;
            $mandante->documento_id = $form->run;
            $mandante->persona_juridica_flag = 1;
            $mandante->nombres = strtoupper(trim($form->razonSocial));
            $mandante->fecha_registro = date('Y-m-d H:i:s');
            $mandante->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
            $mandante->save();
        } else {
            \Log::debug('Actualizando mandante '.$form->run);
            $mandante->nombres = strtoupper(trim($form->razonSocial));
            $mandante->fecha_modificacion = date('Y-m-d H:i:s');
            $mandante->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
            $mandante->save();
        }

        $faena = null;

        if ($form->faena) {

            $faena =
                FaenaModel::
                    where('nombre', '=', trim(strtoupper($form->faena)))
                    ->where('vigencia', '=', 1)
                    ->get();

            if ($faena) {
                $faena = new FaenaModel();
                $faena->nombre = $form->faena;
                $faena->mandante_persona_id = $mandante->persona_id;
                $faena->registro_fecha = date("Y-m-d H:i:s");
                $faena->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
                $faena->vigencia = 1;
                $faena->save();
            }
                
        }

        $recepcion = new RecepcionModel();

        \Log::debug("Recepcion ".isset($_SESSION["recepcion_edit_id"])." / ".$recepcion_id);

        if ($recepcion_id) {

            \Log::debug("Recupereando recepción");
            // RECEPCIÓN  EN EDICIÓN
            $recepcion = RecepcionModel::find($recepcion_id);

        } else {

            \Log::debug("Poblando nueva recepción.");

            $recepcion->recepcion_estado_id = RecepcionEstadoModel::all()->first()->recepcion_estado_id;
            $recepcion->registro_fecha = date("Y-m-d H:i:s");
            $recepcion->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
            $recepcion->recepcion_fecha = date("Y-m-d");

        }

        \Log::debug('Mandante '.$mandante->persona_id);
        $recepcion->equipo = $form->equipo;
        $recepcion->faena_id = (isset($faena->faena_id)?$faena->faena_id:null);
        $recepcion->movil_id = $movil->movil_id;
        $recepcion->responsable_persona_id = $persona->persona_id;
        $recepcion->mandante_persona_id = $mandante->persona_id;
        $recepcion->mandante_nombre = strtoupper(trim($form->razonSocial));
        \Log::debug("Almacenando recepcion... ");
        $recepcion->save();

        \Log::debug("Recepcion almacenada ".$recepcion->recepcion_id);

        // KLM
        $historial = new MovilHistorialModel();
        $historial->movil_id = $movil->movil_id;
        $historial->movil_id = $movil->movil_id;
        $historial->recepcion_id = $recepcion->recepcion_id;
        $historial->accion_id = (isset($_SESSION['recepcion_edit_id']) && $_SESSION['recepcion_edit_id']?4:2);
        $historial->kilometraje = $form->kilometraje;
        $historial->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
        $historial->registro_fecha = date('Y-m-d H:i:s');
        $historial->save();

        $servicio = ServicioModel::all();
        $servicio_list = [];
        foreach($servicio as $s) {
            if (isset($form->{'servicio_'.$s->servicio_id})) {
                $servicio_list[ ]= $s->servicio_id;
            }
        }

        \Log::debug('Servicios');
        \Log::debug($servicio_list);
        
        if (!$recepcion_id) {

            // set servicios
            foreach($servicio_list as $s) {
                $servicio = new RecepcionServicioModel();
                $servicio->recepcion_id = $recepcion->recepcion_id;
                $servicio->servicio_id = $s;
                $servicio->observacion = 'SIN OBSERVACIÓN';
                $servicio->registro_fecha = date('Y-m-d H:i:s');
                $servicio->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
                $servicio->save();
            }

        }

        if (!$recepcion_id) { // NUEVA RECEPCIÓN

            $checklist = RecepcionChecklistCategoriaModel::All();
            foreach($checklist as $k=>$c) {
                $c->getItem();
                foreach($c->item as $i) {
                    
                    if (isset($form->{'checklist_'.$i->recepcion_checklist_item_id})) {

                        $cl = new RecepcionChecklistModel();
                        $cl->recepcion_id = $recepcion->recepcion_id;
                        $cl->recepcion_checklist_item_id = $i->recepcion_checklist_item_id;
                        $cl->recepcion_checklist_version = 1;
                        $cl->ambito_valor = $form->{'checklist_'.$i->recepcion_checklist_item_id};
                        $cl->registro_fecha = date('Y-m-d H:i:s');
                        $cl->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
                        $cl->save();

                    } else {

                        \Log::debug('Propiedad no existe');
                    }

                }
            }

        }


        if (!$recepcion_id) {

            if (isset($_SESSION["recepcion_tmp_files"])) {

                \Log::debug('Guardando imágenes');
                \Log::debug($_SESSION["recepcion_tmp_files"]);
                $files = $_SESSION["recepcion_tmp_files"];

                $comentarios = isset($_SESSION["recepcion_tmp_comments"])?$_SESSION["recepcion_tmp_comments"]:[];
                foreach($files as $k=>$f) {
                    \Log::debug($f);
                    $imagen = new RecepcionImagenModel();
                    $imagen->recepcion_id = $recepcion->recepcion_id;
                    \Log::debug("HOME_APP ".env('HOME_APP'));
                    $imagen->archivo_contenido = file_get_contents(env('HOME_APP').'/storage/tmp/'.$f);
                    $imagen->observacion = isset($comentarios[$k])?$comentarios[$k]:null;
                    $imagen->registro_fecha = date('Y-m-d H:i:s');
                    $imagen->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
                    $imagen->save();
                }
                $_SESSION["recepcion_tmp_files"] = null;
                $_SESSION["recepcion_tmp_comments"] = null;
            }

            foreach(['mecanico', 'cliente'] as $entidad) {

                if (isset($_SESSION["comentario_".$entidad])) {
                    $c = $_SESSION["comentario_".$entidad];

                    $unset =
                        RecepcionComentarioModel::
                            where('recepcion_id', '=', $recepcion_id)
                            ->where('rol', '=', $entidad)
                            ->delete();

                    foreach($c as $com) {
                        $comentario = new RecepcionComentarioModel();
                        $comentario->recepcion_id = $recepcion->recepcion_id;
                        $comentario->rol = $entidad;
                        $comentario->observacion = trim($com);
                        $comentario->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
                        $comentario->save();
                        $_SESSION["comentario_".$entidad] = null;
                    }
                }

            }

        }

        //\Log::debug('SETEANDO ID A NULO ('.$_SESSION["recepcion_edit_id"].')');
        $_SESSION["recepcion_edit_id"] = null;
        $_SESSION["recepcion_print_id"] = isset($recepcion->recepcion_id) ? encode($recepcion->recepcion_id, env('AGRO_KEY')) : 0;

        return 
            [
                "status"=>"success",
                "recepcion_id"=>isset($recepcion->recepcion_id) ? encode($recepcion->recepcion_id, env('AGRO_KEY')) : 0,
                "msg"=>($recepcion_id?"Recepción ".$recepcion->recepcion_id." actualizada":"Nueva recepción registrada #".$recepcion->recepcion_id),
                "redirect"=>(isset($recepcion_id) && $recepcion_id?$recepcion_id:'')];

    }

    static function printRececpion($recepcion_id, Request $req) {

        \Log::debug("recepcion_id decode ".decode($recepcion_id, env('AGRO_KEY')));

        if (!decode($recepcion_id, env('AGRO_KEY'))) {
            return "Invocaci&oacute;n inconsistente (A)";
        }

        $recepcion_id = decode($recepcion_id, env('AGRO_KEY'));
        $recepcion = RecepcionModel::find($recepcion_id);
        if (!$recepcion) {
            return "Invocaci&oacute;n inconsistente (B)";
        }

        \Log::debug("Recepcion ".$recepcion);

        $recepcion_form = new RecepcionModel();
        $recepcion_form->detail = RecepcionitemModel::where("recepcion_id", "=", $recepcion_id)->get();
        $recepcion_form->recepcion_id = $recepcion_id;
        $recepcion_form->recepcion = $recepcion;
        $recepcion_form->faena = ($recepcion->faena_id?FaenaModel::find($recepcion->faena_id):null);
        $recepcion_form->mandante = PersonaModel::find($recepcion->mandante_id);
        $recepcion_form->movil = MovilModel::find($recepcion->movil_id);
        $recepcion_form->movil->modelo = FabricanteModeloModel::find($recepcion_form->movil->fabricante_modelo_id);
        $recepcion_form->movil->fabricante = ($recepcion_form->movil->modelo)?FabricanteModel::find($recepcion_form->movil->modelo->fabricante_id):null;
        $recepcion_form->responsable = PersonaModel::find($recepcion->responsable_persona_id);
        $recepcion_form->responsable->contacto = PersonaContactoModel::where("persona_id", "=", $recepcion_form->responsable->persona_id)->orderBy('fecha_registro', 'DESC')->get()->last();
        $imagen = RecepcionImagenModel::where("recepcion_id", "=", $recepcion_id)->get();

        $recepcion_form->checklist = RecepcionChecklistModel::where("recepcion_id", "=", $recepcion_id)->orderBy('recepcion_checklist_item_id', 'ASC')->get();
        foreach($recepcion_form->checklist as $k=>$c) {
            $recepcion_form->checklist[$k]->item = $checklist_item = RecepcionChecklistItemModel::find($c->recepcion_checklist_item_id);
            $recepcion_form->checklist[$k]->item_categoria = RecepcionChecklistCategoriaModel::find($recepcion_form->checklist[$k]->item->recepcion_checklist_categoria_id);

        }

        $recepcion_form->comentario_cliente =
            RecepcionComentarioModel::
                where('recepcion_id', '=', $recepcion_id)
                ->where('rol', '=', "cliente")
                ->get();
        $recepcion_form->comentario_mecanico =
        RecepcionComentarioModel::
            where('recepcion_id', '=', $recepcion_id)
            ->where('rol', '=', "mecanico")
            ->get();
        
        \Log::debug("Comentario");

        $recepcion_form->servicios = RecepcionServicioModel::where("recepcion_id", "=", $recepcion_id)->get();
        foreach($recepcion_form->servicios as $k=>$s) {
            $recepcion_form->servicios[$k]->servicio = ServicioModel::find($s->servicio_id);
        }

        return view("print/print-recepcion")->with(["recepcion_id"=>$recepcion_id, "recepcion_form"=>$recepcion_form, "imagen"=>$imagen]);

    }

    static function edit($recepcion_id, Request $req) {

        $_SESSION["recepcion_tmp_files"] = null;
        $_SESSION["recepcion_tmp_comments"] = null;

        \Log::debug(__METHOD__." - Editando Recepcion ".$recepcion_id);

        $recepcion = RecepcionModel::find($recepcion_id);

        if (!$recepcion) {
            $form = FormController::getRecepcionForm($req);
            return view('work', ['selection' => 'work', "form"=>$form]);
        }

        $_SESSION['recepcion_edit_id'] = $recepcion_id;
        \Log::debug(__METHOD__." - EDITANDO  Recepcion session ".$_SESSION["recepcion_edit_id"]);


        $recepcion->movil = MovilModel::find($recepcion->movil_id);
        $recepcion->movil->fabricante_id = $recepcion->movil->fabricante_modelo_id?FabricanteModeloModel::find($recepcion->movil->fabricante_modelo_id)->fabricante_id:null;
        $recepcion->faena = FaenaModel::find($recepcion->faena_id);

        \Log::debug(__METHOD__." - Responable ".$recepcion->responsable_persona_id);
        if ($recepcion->responsable_persona_id) {

            $recepcion->responsable = 
                PersonaModel::where('persona_id', '=', $recepcion->responsable_persona_id)
                ->where('persona_juridica_flag', '=', '0')
                ->get()
                ->first();
            if ($recepcion->responsable) {
                $recepcion->responsable->contacto =
                    PersonaContactoModel::
                        where('persona_id', '=', $recepcion->responsable->persona_id)
                        ->orderBy('fecha_registro', 'DESC')
                        ->get()
                        ->first();
            }

        }

        \Log::debug(__METHOD__." - Responsable ".$recepcion->responsable);
        \Log::debug(__METHOD__." - Mandante ".$recepcion->mandante_persona_id);
        if ($recepcion->mandante_persona_id) {

            $recepcion->mandante = 
                PersonaModel::where('persona_id', '=', $recepcion->mandante_persona_id)
                ->where('persona_juridica_flag', '=', '1')
                ->get()
                ->first();
            if ($recepcion->mandante) {
                $recepcion->mandante->contacto =
                    PersonaContactoModel::
                        where('persona_id', '=', $recepcion->mandante->persona_id)
                        ->orderBy('fecha_registro', 'DESC')
                        ->get()
                        ->first();
            }

        }

        $historial = MovilHistorialModel::where('recepcion_id', '=', $recepcion->recepcion_id)->orderBy('registro_fecha', 'DESC')->get();
        if (count($historial)) {
            $recepcion->historial = $historial[0];
        }

        // IMÁGENES
        $imagen = RecepcionImagenModel::where('recepcion_id', '=', $recepcion_id)->get();

        $imagen_count = 1;
        $imagen_list = [];
        $comment_list = [];

        foreach ($imagen as $i) {

            $imagen_filename = date('Ymd_His').'_'.$imagen_count++;
            $imagen_list[] = 
                [
                    "filename"=>$imagen_filename,
                    "comment"=>$i->observacion,
                    //"recepcion_imagem_id"=>$recepcion_imagen_id,
                ];
            $comment_list[] = $i->observacion;
            file_put_contents(env('HOME_APP')."/storage/tmp/".$imagen_filename, $i->archivo_contenido);

        }

        $recepcion->imagen = $imagen_list;

        \Log::debug("Cantidad de imágenes ".count($imagen_list));

        $_SESSION["recepcion_tmp_files"] = $imagen_list;
        $_SESSION["recepcion_tmp_comments"] = $comment_list;

        $form = FormController::getRecepcionForm($req);

        return view('car-reception-checklist-edit', ['selection' => 'work', "form"=>$form, "recepcion"=>$recepcion]);

    }   

    static function getRecepcionMovilPatente(Request $req) {

        $movil = MovilModel::whereRaw("UPPER(TRIM(patente)) = '".strtoupper(trim($req->input('patente')))."'")->get()->first();
        $historial = new MovilHistorialModel();

        if ($movil) {
            
            $modelo = ($movil->fabricante_modelo_id?FabricanteModeloModel::find($movil->fabricante_modelo_id):new FabricanteModelo());

            if ($modelo->fabricante_id) {
                $movil->fabricante_id = FabricanteModel::find($modelo->fabricante_id)->fabricante_id;
            }

            if ($movil->movil_id) {
                $movil->recepcion = RecepcionModel::where('movil_id', '=', $movil->movil_id)->orderBy('registro_fecha', 'DESC')->first();
            } else {
                $movil->recepcion = new RecepcionModel();
            }

            $historial = MovilHistorialModel::where('movil_id', '=', $movil->movil_id)->orderBy('registro_fecha', 'DESC')->get()->first();
            \Log::debug($historial);

        }
        
        if ($movil) {
            return ['status'=>'founded', 'recepcionMovil' => $movil, 'klm'=> ($historial?$historial->kilometraje:0)];
        } else {
            return ['status'=>'not-found', 'msg' => 'Móvil no encontrado.'];
        }

    }

    static function showWork(Request $req) {

        $cierre = $req->input('cierre');

        if (!AuthenticationController::sessionUser()) {
            return redirect('/login');
        }

        $usuario = [];

        $usuario = UsuarioModel::find(decode($_SESSION["user_session"], env('AGRO_KEY')));
        $usuario->accesos = get_accesos($usuario->usuario_id);
        $persona = PersonaModel::find($usuario->persona_id);

        $form =  FormController::getWorkForm($req, $usuario);
        
        return view('work')->with([ 'selection' => 'work', 'persona'=>$persona, 'form'=>$form, "usuario"=>$usuario, "cierre"=>$cierre ]);

    }

    static function showDetail($recepcion_id = null, Request $req) {

        if (!$usuario = AuthenticationController::sessionUser()) {
            return redirect('/login');
        }

        if (!$recepcion_id) {
            return view('login')->with(["msg"=>"Invocación inconsistente."]);
        }

        $_SESSION['recepcion_edit_id'] = $recepcion_id;

        $form =  FormController::getWorkRecepcionForm($recepcion_id);

        return view('recepcion-work')->with(['selection'=>'work', 'form'=>$form, 'usuario'=>$usuario]);

    }

    static function setEntrega($recepcion_id, Request $req) {

        if (!isset($_SESSION["recepcion_edit_id"]) || $_SESSION["recepcion_edit_id"] != $_SESSION["recepcion_edit_id"]) {

            return [
                "status"=>"error",
                "msg"=>"Invocación inconsistente. (A)"
            ];

        }

        $recepcion = RecepcionModel::find($_SESSION["recepcion_edit_id"]);

        if (!$recepcion) {

            return [
                "status"=>"error",
                "msg"=>"Invocación inconsistente. (B)"
            ];

        }

        if (!$recepcion->entrega_flag) {
            $estado = RecepcionEstadoModel::where('nombre', '=', 'ENTREGADO')->get()->first();
            $recepcion->recepcion_estado_id = $estado->recepcion_estado_id;
            $recepcion->entrega_flag = 1;
            $recepcion->entrega_registro_fecha = date('Y-m-d H:i:s');
            $recepcion->entrega_usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
        } else {
            $estado = RecepcionEstadoModel::where('nombre', '=', 'ENTREGA ANULADA')->get()->first();
            $recepcion->recepcion_estado_id = $estado->recepcion_estado_id;
            $recepcion->entrega_flag = 0;
            $recepcion->entrega_registro_fecha = date('Y-m-d H:i:s');
            $recepcion->entrega_usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
        }

        if ($recepcion->save()) {
            return ["status"=>"success", 'entrega'=>$recepcion->entrega_flag];
        } else {
            return ["status"=>"error", "msg"=>"Se ha producido un problema al intentar establecer el nuevo estado."];
        }

    }

    static function addComentario($entidad, Request $req) {

        \Log::debug("Almacenando ".$entidad);
        $comentario_list = [];

        if (isset($_SESSION["comentario_".$entidad])) {
            \Log::debug('Sesion existe - SET');
            $comentario_list = $_SESSION["comentario_".$entidad];
        }

        $comentario_list[] = $req->input('comentario');
        $_SESSION["comentario_".$entidad] = $comentario_list;

        return ["status"=>"success"];

    }

    static function removeComentario($entidad, Request $req) {

        $comentario_list = [];

        if (isset($_SESSION["comentario_".$entidad])) {
            $comentario_list = $_SESSION["comentario_".$entidad];
        }

        $id = $req->input("id");
        \Log::debug("ID ".$id);
        unset($comentario_list[$id]);

        $_SESSION["comentario_".$entidad] = $comentario_list;

        return ["status"=>"success"];

    }

    static function getComentario($entidad, Request $req) {

        \Log::debug("Recepcion id ".$req->input('recepcionId'));
        if ($req->input('recepcionId')) {

            $recepcion_id = $req->input('recepcionId');

            $comentario = RecepcionComentarioModel::where("recepcion_id", "=", $recepcion_id)->get();
            $comentario_rol = [];

            foreach($comentario as $c) {
                $comentario_rol[$c->rol][] = $c->observacion;
            }

            foreach($comentario_rol as $k=>$c) {
                $_SESSION["comentario_".$k] = $c;
            }

        }

        $html = '';
        $comentario_list = [];

        if (isset($_SESSION["comentario_".$entidad])) {
            $comentario_list = $_SESSION["comentario_".$entidad];
        }

        foreach($comentario_list as $k=>$c) {
            $html.='
                <tr>
                    <td width="1%">'.($k+1).'</td>
                    <td>'.$c.'</td>
                    <td width="1%">
                        <button type="button" class ="btn btn-danger btn-sm" onclick="removeObservacion(\''.$entidad.'\', \''.$k.'\');"><i class="fa fa-trash"></i></button>
                    </td>
                </tr>';
        }

        return ["status"=>"success", "html"=>$html];

    }

    static function getRecepcionChecklist(Request $req) {

        if (!$req->input('tipo') && $req->input('tipo') != 'm' && $req->input('tipo') != 'i') {
            return ["status"=>"error", "msg"=>"Invocación inconsistente"];
        }

        $recepcion_id = $req->input('recepcionId');
        $tipo = $req->input('tipo');
        $servicio = ServicioModel::where('recepcion_tipo_id', '=', $tipo)->get();

        $recepcion_servicio_list = [];
        if ($recepcion_id) {
            $recepcion_servicio = RecepcionServicioModel::where('recepcion_id', '=', $recepcion_id)->get();
            foreach($recepcion_servicio as $rs) {
                $recepcion_servicio_list[] = $rs->servicio_id;
            }
        }

        $html = '';
        for($s = 0; $s < count($servicio); $s+=2) {

            $html.='
                <tr>
                    <td width="5%">
                        <input name="servicio_'.$servicio[$s]->servicio_id.'" id="servicio_'.$servicio[$s]->servicio_id.'" type="'.$servicio[$s]->flag_tipo.'" '.(array_search($servicio[$s]->servicio_id, $recepcion_servicio_list) !== false ? 'checked':'').'>
                    </td>
                    <td>
                        <label for="servicio_'.$servicio[$s]->servicio_id.'">'.$servicio[$s]->nombre.'</label>
                     </td>
                    <td width="5%">
                        <input name="servicio_'.$servicio[$s+1]->servicio_id.'" id="servicio_'.$servicio[$s+1]->servicio_id.'" type="'.$servicio[$s+1]->flag_tipo.'" '.(array_search($servicio[$s+1]->servicio_id, $recepcion_servicio_list) !== false ? 'checked':'').'>
                    </td>
                    <td>
                        <label for="servicio_'.$servicio[$s+1]->servicio_id.'">'.$servicio[$s+1]->nombre.'</label>
                    </td>
                </tr>';
        }

        if (!count($servicio)) {
            $html = '<tr><td colspan="2"><b><i>No hay checklist asociado.</i></b></td></tr>';
        }

        return ["status"=>"success", "html"=>$html];

    }

    static function getRecepcionCheckList_(Request $req) {

        $check_list = [];
        if ($req->input('recepcionId')) {
            $recepcion_id = $req->input('recepcionId');
            $check = RecepcionChecklistModel::where('recepcion_id', '=', $recepcion_id)->get();
            foreach($check as $c) {
                $check_list[$c->recepcion_checklist_item_id] = $c->ambito_valor;
            }
        }

        \Log::debug($check_list);

        $html = '';
        $checklist = RecepcionChecklistCategoriaModel::all();

        foreach($checklist as $k=>$c) {

            $valores = RecepcionChecklistAmbitoModel::where('recepcion_checklist_categoria_id', '=', $c->recepcion_checklist_categoria_id)->get();
            $valores_html = '';

            foreach ($valores as $v) {
                $valores_html.='
                    <td align="center" width="1%">
                        <b>'.$v->valor.'</b>
                    </td>';
            }
            $html.='
                <div class="col-lg-6">
                    <table class="table table-bordered table-striped" width="100%">
                        <tr>
                            <td><b>'.$c->nombre.'</b></td>
                            '.$valores_html.'
                        </tr>';

            $checklist[$k]->getItem();

            foreach($c->item as $i) {

                $checkbox = '';
                foreach ($valores as $v) {

                    $checkbox.= '
                        <td align="center">
                            <input type="radio"
                                name="checklist_'.$i->recepcion_checklist_item_id.'"
                                id="checklist_'.$i->recepcion_checklist_item_id.'_'.$v->recepcion_checklist_ambito_id.'" value="'.$v->valor.'"
                                '.(($v->valor == 'N/A' && !isset($check_list[$i->recepcion_checklist_item_id])) || (isset($check_list[$i->recepcion_checklist_item_id]) && $check_list[$i->recepcion_checklist_item_id] == $v->valor) ?'checked':'').'
                                >
                        </td>';
                }

                $html.='
                    <tr>
                        <td>'.$i->nombre.'</td>
                        '.$checkbox.'
                    </tr>';
            }

            $html.='
                    </table>
                </div>';

        }

        return ["status"=>"success", "html"=>$html];

    }

    static function unsetRecepcion($recepcion_id, Request $req) {

        $recepcion = RecepcionModel::find($recepcion_id);

        if ($recepcion) {

            $recepcion->nulo_flag = 1;
            $recepcion->nulo_usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
            $recepcion->nulo_registro_fecha = date('Y-m-d H:i:s');
            $recepcion->recepcion_estado_id = RecepcionEstadoModel::where('nombre', '=', 'NULO')->get()->first()->recepcion_estado_id;
            $recepcion->save();

            return ["status"=>"success", "msg"=>"Recepción anulada.", "prop"=>"action", "value"=>url('/option/work')];

        } else {

            return ["status"=>"error", "Invocación inconsistente."];

        }

    }

    static function getServicio(Request $req) {

        \Log::debug('Recepción '.$req->input('recepcionId'));

        if (!$req->input('recepcionId')) {
            return ['status'=>"error", "msg"=>"Invocación inconsistente."];
        }
        $recepcion_id = $req->input('recepcionId');
        $recepcion = RecepcionModel::find($recepcion_id);

        $servicio = 
            RecepcionServicioModel::
                where('recepcion_id', '=', $recepcion_id)
                ->get();
        $html = '';

        \Log::debug(__METHOD__." - servicios ".count($servicio));

        foreach($servicio as $s) {

            $check_imagen = '
                <button type="button" class="btn btn-info" onclick="$(\'#servicio-id\').val(\''.$s->servicio_id.'\'); $(\'#file-check-img\').click();">
                    <i class="fa fa-camera"></i> Nueva imagen
                </button>
                <br>';

            $imagen =
                RecepcionCheckImagenModel::
                    where('recepcion_id', '=', $recepcion_id)
                    ->where('servicio_id', '=', $s->servicio_id)
                    ->get();
            if (count($imagen)) {
                foreach($imagen as $k=>$i) {
                    $filename = 'R'.$i->recepcion_check_imagen_id.'_check_img';
                    $setFile = file_put_contents(env('HOME_APP').'/public/tmp/'.$filename, $i->archivo_contenido);
                    $check_imagen.='
                        <div style="position:relative">
                            <img class="responsive-img" src="'.asset('tmp/'.$filename).'" width="100%" style="border-image:13px; border-inline-color:red;">
                            <div class="btn btn-danger btn-sm" style="position:absolute; top:10px; left:10px; cursor: pointer; border:1px" onclick="if (!confirm(\'¿Desea quitar esta imagen?\')) return; unsetCheckImagen(\''.$i->recepcion_check_imagen_id.'\');" alt="Quitar imagen">
                                <div><i border="0"  class="fa fa-trash" width="300" height="300"/> Borrar</div>
                            </div>
                        </div>';

                }
            } else {
                $check_imagen.='Sin im&aacute;genes.';
            }
                
            $insumos_cantidad =
                RecepcionItemModel::
                    where('recepcion_servicio_id', '=', $s->recepcion_servicio_id)
                    ->join('carmaint_manager.ge_item', 'ga_recepcion_item.item_id', 'ge_item.item_id')
                    ->get();
                    //->count();
            $insumos_html = '';
            foreach($insumos_cantidad as $i) {
                $insumos_html.= '
                    <span class="badge badge-info">'.$i->nombre.' ('.$i->item_cantidad.')</span>';
            }
            

            $serv = ServicioModel::find($s->servicio_id);
            \Log::debug($serv);

            $hh = 'PENDIENTE';
            if ($s->inicio_registro_fecha) {
                $horaInicio = new \DateTime($s->inicio_registro_fecha);
                $horaTermino = new \DateTime($s->termino_registro_fecha?$s->termino_registro_fecha:date('Y-m-d H:i:s'));
                
                $interval = $horaTermino->diff($horaInicio);
                if ($s->termino_registro_fecha) {
                    $hh = '<span class="alert alert-info"><b>'.$interval->format('%H:%i:%s').'</b></span>';
                } else {
                    $hh = '<span class="text text-danger"><b>'.$interval->format('%H:%i:%s').'</b></span>';
                }
            }

            $html.= '
                <tr '.($s->termino_registro_fecha ? 'style="background:#6DF3A2;"': ($s->inicio_registro_fecha?'style="background:#F1AD86;"':'') ).'>
                    <td style="vertical-align: top;">
                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="m620-284 56-56q6-6 6-14t-6-14L540-505q4-11 6-22t2-25q0-57-40.5-97.5T410-690q-17 0-34 4.5T343-673l94 94-56 56-94-94q-8 16-12.5 33t-4.5 34q0 57 40.5 97.5T408-412q13 0 24.5-2t22.5-6l137 136q6 6 14 6t14-6ZM480-80q-83 0-156-31.5T197-197q-54-54-85.5-127T80-480q0-83 31.5-156T197-763q54-54 127-85.5T480-880q83 0 156 31.5T763-763q54 54 85.5 127T880-480q0 83-31.5 156T763-197q-54 54-127 85.5T480-80Zm0-80q134 0 227-93t93-227q0-134-93-227t-227-93q-134 0-227 93t-93 227q0 134 93 227t227 93Zm0-320Z"/></svg> 
                        '.$serv->nombre.'<br>
                        <small>
                        '.$serv->descripcion.'<br>
                        <b>Est. 05:00hrs</b>
                        </small>
                    </td>
                    <td style="vertical-align: top; text-align:left" align="center">
                        <button type="button" class="btn btn-primary btn-sm" onclick="showServicioProductoAdd(\''.$s->recepcion_servicio_id.'\');" title="Agregar insumos">
                            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="M756-120 537-339l84-84 219 219-84 84Zm-552 0-84-84 276-276-68-68-28 28-51-51v82l-28 28-121-121 28-28h82l-50-50 142-142q20-20 43-29t47-9q24 0 47 9t43 29l-92 92 50 50-28 28 68 68 90-90q-4-11-6.5-23t-2.5-24q0-59 40.5-99.5T701-841q15 0 28.5 3t27.5 9l-99 99 72 72 99-99q7 14 9.5 27.5T841-701q0 59-40.5 99.5T701-561q-12 0-24-2t-23-7L204-120Z"/></svg>
                            ('.count($insumos_cantidad).')
                        </button><br>
                        '.$insumos_html.'
                    </td>
                    <td style="vertical-align: top;">
                        '.$check_imagen.'
                    </td>
                    <!--
                    <td style="vertical-align: top;">'.
                        ($s->inicio_registro_fecha?'<svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="M320-200v-560l440 280-440 280Zm80-280Zm0 134 210-134-210-134v268Z"/></svg>':'').' <small>'.$s->inicio_registro_fecha.'</small>'.
                        ($s->termino_registro_fecha?'<br><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="M320-640v320-320Zm-80 400v-480h480v480H240Zm80-80h320v-320H320v320Z"/></svg>':'').' <small>'.$s->termino_registro_fecha.'</small>
                    </td>
                    -->
                    <!--
                    <td style="vertical-align: top;">'.$hh.'</td>
                    >-->
                    '.($recepcion->apronacion_flag?
                        '<td width="1%" align="center">
                        '.(!$s->inicio_registro_fecha?
                            '<button type="button" class="btn btn-success" onclick="if (confirm(\'¿Está seguro de proceder con la actividad?\')) { startServicio(\''.$recepcion->recepcion_id.'\', \''.$s->recepcion_servicio_id.'\'); }">
                                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="M200-120v-680h360l16 80h224v400H520l-16-80H280v280h-80Zm300-440Zm86 160h134v-240H510l-16-80H280v240h290l16 80Z"/></svg>
                                Iniciar
                            </button>':
                                (!$s->termino_registro_fecha?
                                '<button type="button" class="btn btn-danger" onclick="if (confirm(\'¿Está seguro de finalizar con la actividad?\')) { startServicio(\''.$recepcion->recepcion_id.'\', \''.$s->recepcion_servicio_id.'\'); }">
                                    <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="M360-720h80v-80h-80v80Zm160 0v-80h80v80h-80ZM360-400v-80h80v80h-80Zm320-160v-80h80v80h-80Zm0 160v-80h80v80h-80Zm-160 0v-80h80v80h-80Zm160-320v-80h80v80h-80Zm-240 80v-80h80v80h-80ZM200-160v-640h80v80h80v80h-80v80h80v80h-80v320h-80Zm400-320v-80h80v80h-80Zm-160 0v-80h80v80h-80Zm-80-80v-80h80v80h-80Zm160 0v-80h80v80h-80Zm80-80v-80h80v80h-80Z"/></svg>
                                    Ejecutando
                                </button>':'<span class="alert alert-success">Finalizado</span>')
                            )
                    :'').'

                    </td>
                    <td style="vertical-align:top; text-align:left;">
                        <button class="btn btn-sm btn-primary" onclick="showRecepcionObservacionEdit(\''.$s->recepcion_servicio_id.'\');">Editar</button><br>
                        <div class="text text-primary">'.$s->observacion.'</div>
                    </td>
                </tr>';
        }

        if (!count($servicio)) {
            $html = '<tr><td colspan="5"><b>No hay servicios asociados</b></td></tr>';
        }

        return ['status'=>"success", 'html'=>$html];

    }

    static function setServiciocheck(Request $req) {

        \Log::debug($req->input('recepcionId')." ".$req->input('recepcionServicioId'));

        if (!$req->input('recepcionServicioId')) {
            return ["status"=>"error", "msg"=>"Invocación inconsistente.(1)"];
        }

        $recepcion_id = $req->input('recepcionId');
        $recepcion_servicio_id = $req->input('recepcionServicioId');

        $recepcion = RecepcionModel::find($recepcion_id);

        $servicio =
            RecepcionServicioModel::
                where('recepcion_id', '=', $recepcion_id)
                ->where('recepcion_servicio_id', '=', $recepcion_servicio_id)
                ->get();
        if (count($servicio)) {

            foreach($servicio as $k=>$s) {
                if ($s->inicio_registro_fecha) {
                    $servicio[$k]->termino_registro_fecha = date('Y-m-d H:i:s');
                } else {
                    $servicio[$k]->inicio_registro_fecha = date('Y-m-d H:i:s');
                }
                $servicio[$k]->save();
            }

            return ['status'=>'success', 'recepcion_id'=>$recepcion_id];

        } else {

            return ['status'=>'error', 'msg'=>'Invocación inconsistente.(2)'];

        }
    }

    static function getRecepcion(Request $req) {

        if (!isset($_SESSION["recepcion_edit_id"]) || !$_SESSION["recepcion_edit_id"]) {
            \Log::debug('No se encontró el Id de recepción en sesión.');
            return ['status'=>'error', 'msg'=>'Invocación inconsistente (1)'];
        }

        $_SESSION["recepcion_servicio_edit_id"] = null;
        \Log::debug("Recepcion servicio Id ".$req->input('recepcionServicioId'));
        if ($req->input('recepcionServicioId')) {
            $_SESSION["recepcion_servicio_edit_id"] = $req->input('recepcionServicioId');
        }

        $recepcion_id = $_SESSION["recepcion_edit_id"];
        $recepcion = RecepcionModel::find($recepcion_id);

        return ["status"=>"success", "recepcion"=>$recepcion, "recepcion_servicio_id"=>$_SESSION["recepcion_servicio_edit_id"]];

    }

    static function removeSessionRecepcion() {

        if (!isset($_SESSION["recepcion_edit_id"]) || !$_SESSION["recepcion_edit_id"]) {
            return ['status'=>'error', 'msg'=>'Invocación inconsistente (1)'];
        }
        
        $_SESSION["recepcion_edit_id"] = null;

        return ["status"=>"success", "msg"=>"Recepción desvinculada"];

    }

    static function next($recepcion_id, Request $req) {

        $recepcion = RecepcionModel::find($recepcion_id);
        if ($recepcion) {

            $next =
                RecepcionModel::
                    where('recepcion_id', '>', $recepcion->recepcion_id)
                    ->orderBy('recepcion_id', 'ASC')
                    ->get()
                    ->first();
            $url = 'work';
            $form = 'form-recepcion-work';
            $method = 'GET';

            if ($next) {
                $url = url('/recepcion-detail')."/".$next->recepcion_id;
            }

            return [ 'status'=>'success', 'url'=>url('/recepcion-detail')."/".$next->recepcion_id, 'form'=>'form-recepcion-work', 'method'=>$method];

        } else {

            return [ 'status'=>"error", 'msg'=>'Invocación inconsistente.', ];

        }

    }

    static function prev($recepcion_id, Request $req) {

        $recepcion = RecepcionModel::find($recepcion_id);
        if ($recepcion) {

            $next =
                RecepcionModel::
                    where('recepcion_id', '<', $recepcion->recepcion_id)
                    ->orderBy('recepcion_id', 'DESC')
                    ->get()
                    ->first();
            $url = 'work';
            $form = 'form-recepcion-work';
            $method = 'GET';

            if ($next) {
                $url = url('/recepcion-detail')."/".$next->recepcion_id;
            }

            return [ 'status'=>'success', 'url'=>url('/recepcion-detail')."/".$next->recepcion_id, 'form'=>'form-recepcion-work', 'method'=>$method];

        } else {

            return [ 'status'=>"error", 'msg'=>'Invocación inconsistente.', ];

        }

    }

    static function setRecepcionEdit($recepcion_id, Request $req) {

        $_SESSION["recepcion_set_id"] = null;

        $recepcion = RecepcionModel::find($recepcion_id);
        if (!$recepcion) {
            return ['status'=>'error', 'msg'=>'Invocación inconsistente'];
        }

        $_SESSION["recepcion_set_id"] = $recepcion_id;
        return ['status'=>'success', 'recepcion_id'=>$recepcion_id];

    }

    static function unsetRecepcionItem($recepcion_item_id, Request $req) {

        $recepcionItem = RecepcionItemModel::find($recepcion_item_id);
        $recepcion_servicio_id = $recepcionItem->recepcion_servicio_id;
        $recepcion_id = $recepcionItem->recepcion_id;

        if ($recepcionItem) {
            if ($recepcionItem->delete()) {
                return ['status'=>'success', 'recepcion_id'=>$recepcion_id, 'recepcion_servicio_id'=>$recepcion_servicio_id];
            } else {
                return ['status'=>'error', 'msg'=>'Error al intentar desvincular el insumo seleccionado.'];
            }
        } else {
            return ['status'=>'error', 'msg'=>'Invocación inconsistente.'];
        }

    }

    static function setRecepcionItem(Request $req) {

        $item_id = $req->input('itemId');
        $recepcion_id = $req->input('recepcionId');
        $cantidad = $req->input('cantidad');

        if (
            !isset($_SESSION["recepcion_edit_id"]) ||
            !$recepcion_id ||
            $recepcion_id != $_SESSION["recepcion_edit_id"] ||
            !$item_id ||
            !isset($_SESSION["recepcion_servicio_edit_id"])) {
            return ['status'=>'success', 'msg'=>'Invocación inconsistente(1).'];
        }

        $recepcion_servicio_id = $_SESSION["recepcion_servicio_edit_id"];

        $item = ItemModel::find($item_id);
        $precioLista = PrecioListaItemModel::where('item_id', '=', $item->item_id)->get()->first();
        $recepcionServicio = RecepcionServicioModel::find($recepcion_servicio_id);
        $recepcion = RecepcionModel::find($recepcion_id);

        if (!$item || !$recepcionServicio || !$recepcion) {
            return ['status'=>'error', 'msg'=>'Invocación inconsistente(2).'];
        }

        $recepcionItem = new RecepcionItemModel();
        $recepcionItem->recepcion_id = $recepcion->recepcion_id;
        $recepcionItem->recepcion_servicio_id = $recepcionServicio->recepcion_servicio_id;
        $recepcionItem->item_id = $item->item_id;
        $recepcionItem->valor = (isset($precioListaItem) ? $precioListaItem->valor:0);
        $recepcionItem->item_cantidad = (isset($cantidad)?$cantidad:1);
        $recepcionItem->registro_fecha = date('Y-m-d H:i:s');
        $recepcionItem->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
        if ($recepcionItem->save()) {
            return ['status'=>'success', 'msg'=>''];
        } else {
            return ['status'=>'error', 'msg'=>'Se ha producido un error al intentar asociar el item al servicio seleccionado.'];
        }

    }

    static function setRecepcionServicio(Request $req) {

        $servicio_id = $req->input('servicioId');
        $servicio = ServicioModel::find($servicio_id);
        $recepcion_id = $req->input('recepcionId');
        $recepcion = RecepcionModel::find($recepcion_id);

        if (!$servicio && !$recepcion) {
            return ['status'=>'error', 'msg'=>'Invocación inconsistente'];
        }

        $recepcionServicio = new RecepcionServicioModel();
        $recepcionServicio->recepcion_id = $recepcion_id;
        $recepcionServicio->servicio_id = $servicio_id;
        $recepcionServicio->observacion = '';
        $recepcionServicio->registro_fecha = date('Y-m-d H:i:s');
        $recepcionServicio->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));

        if ($recepcionServicio->save()) {
            return ['status'=>'success'];
        } else {
            return ['status'=>'error', 'msg'=>'Error al intentar agregar servicio'];
        }
        
    }

    static function getRecepcionItem(Request $req) {

        \Log::debug(__METHOD__.' - Recepcion Servicio Id '.$req->input('recepcionServicioId'));

        $recepcion_servicio_id = $req->input('recepcionServicioId');

        $recepcionItem =
            RecepcionItemModel::
                where('ga_recepcion_item.recepcion_servicio_id', '=', $recepcion_servicio_id)
                ->join('carmaint_manager.ge_item', 'ge_item.item_id', 'ga_recepcion_item.item_id')
                ->get();

        \Log::debug(__METHOD__.' - COUNT '.count($recepcionItem));

        $html = '';
        foreach($recepcionItem as $i) {
            $html.='
                <tr>
                    <td>'.$i->item_id.'</td>
                    <td>'.$i->nombre.'</td>
                    <td>'.$i->item_cantidad.'</td>
                    <td>$'.number_format($i->valor, 0, ',', '.').'</td>
                    <td>$'.number_format($i->valor * $i->item_cantidad, 0, ',', '.').'</td>
                    <td>
                        <button type="button" class="btn btn-danger btn-sm" onclick="unsetRecepcionItem(\''.$i->recepcion_item_id.'\');">
                            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="m376-300 104-104 104 104 56-56-104-104 104-104-56-56-104 104-104-104-56 56 104 104-104 104 56 56Zm-96 180q-33 0-56.5-23.5T200-200v-520h-40v-80h200v-40h240v40h200v80h-40v520q0 33-23.5 56.5T680-120H280Zm400-600H280v520h400v-520Zm-400 0v520-520Z"/></svg>
                        </button>
                    </td>
                </tr>';
        }

        if (!count($recepcionItem)) {
            $html='
                <tr>
                    <td colspan="5">No hay insumos asociados al servicio</td>
                </tr>';
        }

        return ['status'=>'success', 'html'=>$html];

    }

    static function getRecepcionInsumosCheck($recepcion_id, Request $req) {

        $recepcion = RecepcionModel::find($recepcion_id);
        $presupuesto =
            PresupuestoModel::
                where('recepcion_id', '=', $recepcion_id)
                ->orderBy('registro_fecha', 'DESC')
                ->get()
                ->first();

        if (!$presupuesto) {
            $html = '<tr><td colspan="5">No se encontraron insumos presupuestados.</td></tr>';
            return ['status'=>'success', 'html'=>$html];
        }

        $html = '';

        $presupuestoItem =
            PresupuestoItemModel::
                where('presupuesto_id', '=', $presupuesto->presupuesto_id)
                ->get();
        
        foreach($presupuestoItem as $i) {

            $item = ItemModel::find($i->item_id);

            $html.='
                <tr>
                    <td>'.$i->presupuesto_item_id.'</td>
                    <td>'.$i->item_id.'</td>
                    <td>'.$item->nombre.'</td>
                    <td>'.$i->item_valor.'</td>
                    <td>'.$i->item_cantidad.'</td>
                </tr>';

        }

        if (count($presupuestoItem)) {
            $html = '<tr><td colspan="5">No se encontraron insumos presupuestados.</td></tr>';
        }

        return ['status'=>'success', 'html'=>$html];

    }

    static function checkItemSearch(Request $req) {

        if (!isset($_SESSION['recepcion_edit_id'])) {
            return ['status'=>"error", 'msg'=>'Invocación inconsistente.'];
        }

        $recepcion_id = $_SESSION['recepcion_edit_id'];
        $txt = $req->input('txt');
        $lista_id = $req->input('listaId');
        $html = '';

        $item = ItemModel::whereRaw("nombre LIKE '%".$txt."%'")->get();

        foreach($item as $i) {
            $html.='
                <tr>
                    <td>'.$i->item_id.'</td>
                    <td>'.$i->nombre.'<br><small>'.$i->descripcion.'</small></td>
                    <td width="10%">
                        <input type="number" class="form-control" id="'.$i->item_id.'_qty_check" name="'.$i->item_id.'_qty_check" value="1" onfocus="this.select();" >
                    </td>
                    <td>
                        <button type="button" class="btn btn-info" onclick="addItemRecepcion(\''.$recepcion_id.'\', \''.$i->item_id.'\', $(\'#'.$i->item_id.'_qty_check\').val(), \''.$lista_id.'\')">
                            <i class="fa fa-plus"></i>
                        </button>
                    </td>
                </tr>';
        }

        return [ 'status'=>'success', 'html'=>$html ];

    }

    static function getRecepcionItemCheck(Request $req) {

        \Log::debug(__METHOD__.' - recuperando items: '.$req->input('recepcionId'));

        $usuario = UsuarioModel::find(decode($_SESSION["user_session"], env('AGRO_KEY')));
        $accesos = get_accesos($usuario->usuario_id);

        $recepcion_id = $req->input('recepcionId');
        $list_id = $req->input('listId');

        $recepcionItem =
            RecepcionItemModel::
                selectRaw("
                    ga_recepcion_item.recepcion_item_id recepcion_item_id,
                    ga_recepcion_item.recepcion_id recepcion_id,
                    ga_recepcion_item.recepcion_servicio_id recepcion_servicio_id,
                    ga_recepcion_item.item_id item_id,
                    ga_recepcion_item.item_cantidad item_cantidad,
                    ga_recepcion_item.recepcion_checklist_item_id recepcion_checklist_item_id,
                    ga_recepcion_item.valor valor,
                    ga_recepcion_item.nulo_flag nulo_flag,
                    ga_recepcion_item.nulo_registro_fecha nulo_registro_fecha,
                    ga_recepcion_item.nulo_usuario_id nulo_usuario_id,
                    ga_recepcion_item.registro_fecha registro_fecha,
                    ga_recepcion_item.usuario_id usuario_id,
                    ge_item.nombre item_nombre,
                    ge_item_tipo.nombre item_tipo_nombre,
                    ge_item_tipo.etiqueta_clase item_tipo_clase
                ")
                ->where('recepcion_id', '=', $recepcion_id)
                ->join('carmaint_manager.ge_item', 'ge_item.item_id', 'ga_recepcion_item.item_id')
                ->join('carmaint_manager.ge_item_tipo', 'ge_item.item_tipo_id', 'ge_item_tipo.item_tipo_id')
                ->get();
        
        $html = '
            <tr>
                <th># Item</th>
                <th>Servicio / Repuesto</th>
                <th>Cantidad</th>
                <th>Imagen</th>
                <th>Acci&oacute;n</th>
            </tr>';

        $items = [];

        foreach($recepcionItem as $i) {

            $imagen =
                RecepcionCheckImagenModel::
                    where('recepcion_item_id', '=', $i->recepcion_item_id)
                    ->get();

            $html.='
                <tr>
                    <td>'.$i->recepcion_item_id.'</td>
                    <td>
                        <span class="badge badge-'.$i->item_tipo_clase.'">'.$i->item_tipo_nombre.'</span><br>'.
                        $i->item_nombre.'
                    </td>
                    <td>'.$i->item_cantidad.'</td>
                    <th width="10%">'.
                    (isset($accesos['Recepción/Chequeo/Agregar imagen'])?
                        '<button type="button" class="btn btn-sm btn-info" onclick="$(\'#recepcion-check-id\').val(\''.$i->recepcion_item_id.'\'); $(\'#file-check-img\').click();">
                            <i class="fa fa-camera"></i> Nueva imagen
                        </button>':''
                    ).'
                        <div id="'.$i->recepcion_item_id.'_imgs">
                        </div>
                    </th>
                    <td>'.
                    (isset($accesos['Recepción/Chequeo/Eliminar ítem'])?
                        '<button type="button" class="btn btn-danger btn-sm" onclick="unsetRecepcionItemCheck(\''.$i->recepcion_id.'\', \''.$i->recepcion_item_id.'\', \''.$list_id.'\');">
                            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="m376-300 104-104 104 104 56-56-104-104 104-104-56-56-104 104-104-104-56 56 104 104-104 104 56 56Zm-96 180q-33 0-56.5-23.5T200-200v-520h-40v-80h200v-40h240v40h200v80h-40v520q0 33-23.5 56.5T680-120H280Zm400-600H280v520h400v-520Zm-400 0v520-520Z"/></svg>
                        </button>':''
                    ).'
                    </td>
                </tr>';

            $items[] = $i->recepcion_item_id;

        }

        if (!count($recepcionItem)) {
            $html='
                <tr>
                    <td colspan="5">No hay insumos asociados al servicio</td>
                </tr>';
        }

        //\Log::debug(__METHOD__.' - Out '.$html);

        return ['status'=>'success', 'html'=>$html, 'items'=>$items];

    }

    static function setRecepcionItemCheck(Request $req) {

        $item_id = $req->input('itemId');
        $recepcion_id = $req->input('recepcionId');
        $cantidad = $req->input('cantidad');

        if (
            !isset($_SESSION["recepcion_edit_id"]) ||
            !$recepcion_id ||
            $recepcion_id != $_SESSION["recepcion_edit_id"] ||
            !$item_id ) {
            return ['status'=>'success', 'msg'=>'Invocación inconsistente(1).'];
        }

        $item = ItemModel::find($item_id);
        $recepcion = RecepcionModel::find($recepcion_id);

        if (!$item || !$recepcion) {
            return ['status'=>'error', 'msg'=>'Invocación inconsistente(2).'];
        }

        $recepcionItem = new RecepcionItemModel();
        $recepcionItem->recepcion_id = $recepcion->recepcion_id;
        $recepcionItem->recepcion_servicio_id = null;
        $recepcionItem->item_id = $item->item_id;
        $recepcionItem->valor = 0;
        $recepcionItem->item_cantidad = (isset($cantidad)?$cantidad:1);
        $recepcionItem->registro_fecha = date('Y-m-d H:i:s');
        $recepcionItem->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
        
        if ($recepcionItem->save()) {
            return ['status'=>'success', 'msg'=>''];
        } else {
            return ['status'=>'error', 'msg'=>'Se ha producido un error al intentar asociar el item al servicio seleccionado.'];
        }

    }

    static function unsetRecepcionItemCheck(Request $req) {

        $recepcionItem = RecepcionItemModel::find($req->input('recepcionItemId'));

        if (!$recepcionItem) {
            return ['status'=>'error', 'msg'=>'Invocación incosistente.'];
        }

        if ($recepcionItem->delete()) {
            return ['status'=>'sucess', 'msg'=>'Item desvinculado.'];
        } else {
            return ['status'=>'error', 'msg'=>'Se ha producido un problema al intentar desvincular el ítem de la recepción.'];
        }

    }

    static function getRecepcionCheckImagen($recepcionItemId = null, Request $req) {

        \Log::debug(__METHOD__.' -  Recepcion #'.$req->input('recepcionId'));
        \Log::debug(__METHOD__.' -  Servicio #'.$req->input('servicioId'));

        $recepcion_id = $req->input('recepcionId');
        $servicio_id = $req->input('servicioId');

        $imagen =
            RecepcionCheckImagenModel::
                where('recepcion_id', '=', $recepcion_id)
                ->where('recepcion_item_id', '=', $recepcionItemId)
                ->get();

        \Log::debug(__METHOD__.' Imágenes '.count($imagen));
        if (!count($imagen)) {
            return ['status'=>'success', 'html'=>'<span class="text text-danger">Sin imágenes</div>'];
        }
        
        $html = '';
        $c = 1;

        foreach($imagen as $i) {

            $filename = date('YmdHis').'_'.$c++;
            file_put_contents(env('HOME_APP').'/public/tmp/'.$filename, $i->archivo_contenido);

            $html.='
                <span><img src="'.asset('tmp').'/'.$filename.'?refresh_'.date('YmdHis').'" width="300px" style="cursor:pointer"></span>';

        }

        return ['status'=>'success', 'html'=>$html];

    }

    static function unsetRecepcionCheckImagen($recepcionCheckImagenId, Request $req) {

        $imagen = RecepcionCheckImagenModel::find($recepcionCheckImagenId);

        if ($imagen) {

            if ($imagen->delete()) {
                return ["status"=>"success"];
            } else {
                return ["status"=>"error", "msg"=>"Se ha producido un problema al intentar eliminar la imagen. (1)"];
            }

        }
        
        return ["status"=>"error", "msg"=>"Se ha producido un problema al intentar eliminar la imagen. (2)"];

    }

    static function getServicioId($recepcionServicioId, Request $req) {

        if (!isset($_SESSION["recepcion_servicio_edit_id"]) || !$_SESSION["recepcion_servicio_edit_id"]) {
            return ["status"=>"error", "msg"=>"Invocación inconsistente"];
        }

        $recepcionServicioId = $_SESSION["recepcion_servicio_edit_id"];
        
        $recepcionServicio = RecepcionServicioModel::find($recepcionServicioId);
        $servicio = ServicioModel::find($recepcionServicio->servicio_id);
        $servicio_html = '<option value="'.$servicio->servicio_id.'" selected onclick="return false;">'.$servicio->nombre.'</option>';

        return ["status"=>"success", "servicio_id"=>$recepcionServicio->servicio_id, "servicio_list"=>$servicio_html];

    }

    static function getChecklistObservacion($recepcionChecklistId, Request $req) {

        $recepcionChecklist = RecepcionChecklistModel::find($recepcionChecklistId);
        if (!$recepcionChecklist) {
            return ['status'=>'error', 'msg'=>'Invocación inconsistente.'];
        }
        $checklistItem = RecepcionChecklistItemModel::find($recepcionChecklist->recepcion_checklist_item_id);
        return ['status'=>'success', 'checklist_item'=>$checklistItem->nombre, 'recepcion_checklist_id'=>$recepcionChecklistId, 'observacion'=>$recepcionChecklist->observacion];
    }

    static function setRecepcionChecklist($recepcionChecklistId, Request $req) {

        $recepcionChecklist = RecepcionChecklistModel::find($recepcionChecklistId);
        $recepcionChecklist->observacion = $req->input("observacion");
        if ($recepcionChecklist->save()) {
            return ["status"=>"success"];
        } else {
            return ["status"=>"error", "msg"=>"Se ha producido un error al intentar almacenar la observación"];
        }

    }

    static function getRecepcionChecklistRev(Request $req) {

        $recepcion = RecepcionModel::find($req->input('recepcionId'));
        $checklist = RecepcionChecklistModel::where('recepcion_id', '=', $req->input('recepcionId'))->get();

        $categoria = RecepcionChecklistCategoriaModel::all();
        $checklist = [];

        foreach($categoria as $k=>$c) {
            $categoria[$k]->getItem();
            $categoria[$k]->ambito = RecepcionChecklistAmbitoModel::where('recepcion_checklist_categoria_id', '=', $c->recepcion_checklist_categoria_id)->get();
            foreach($categoria[$k]->item  as $i) {
                $checklist[trim($i->recepcion_checklist_item_id)] = null;
            }
        }

        $recepcion->checklist = RecepcionChecklistModel::where('recepcion_id', '=', $recepcion->recepcion_id)->get();
        foreach($recepcion->checklist as $c) {
            \Log::debug("Checklist id ".$c->recepcion_checklist_id);
            $checklist[trim($c->recepcion_checklist_item_id)] =
                [
                    "valor"=>$c->ambito_valor,
                    "checklist_id"=>$c->recepcion_checklist_id, 
                    "observacion"=>$c->observacion
                ]; 
        }

        $form = [ 'categoria'=>$categoria, "checklist"=>$checklist ];
        \Log::debug($checklist);
        \Log::debug($form["categoria"]);
        return view('inner/recepcion-checklist')->with(['form'=>$form]);

    }

    static function getAsignacionList($recepcionId, Request $req) {

        $usuario = 
            RecepcionUsuarioModel::
                where('recepcion_id', '=', $recepcionId)
                ->join('carmaint_authorization.au_usuario', 'ga_recepcion_usuario.ejecucion_usuario_id', 'au_usuario.usuario_id')
                ->join('carmaint_person.pe_persona', 'au_usuario.persona_id', 'pe_persona.persona_id')
                ->orderBy('pe_persona.nombres', 'ASC')
                ->orderBy('pe_persona.paterno', 'ASC')
                ->orderBy('pe_persona.materno', 'ASC')
                ->get();

        $html = '';

        foreach($usuario as $u) {
            $html.='
                <tr>
                    <td>'.$u->nombres.'</td>
                    <td>'.$u->paterno.'</td>
                    <td>'.$u->materno.'</td>
                    <td width="1%">
                        <button type="button" class="btn btn-sm btn-danger" onclick="unsetRecepcionUsuario(\''.$recepcionId.'\', \''.$u->ejecucion_usuario_id.'\');">
                            <i class="fa fa-trash"></i>
                        </button>
                    </td>
                </tr>';
        }

        return ["status"=>"success", "asignacion_list"=>$html, "recepcion_id"=>$recepcionId];

    }

    static function unsetRecepcionUsuario($recepcionId, Request $req) {

        $recepcion = RecepcionModel::find($recepcionId);
        $usuario = UsuarioModel::find($req->input("usuarioId"));
        if (!$recepcion || !$usuario) {
            return ["status"=>"error", "msg"=>"Invocación inconsistente."];
        }

        \Log::debug("Usuario ".$usuario->usuario_id);
        \Log::debug("Usuario ".$recepcion->recepcion_id);

        $asignacion =
            RecepcionUsuarioModel::
                where('recepcion_id', '=', $recepcion->recepcion_id)
                ->where('ejecucion_usuario_id', '=', $usuario->usuario_id)
                ->get();

        foreach($asignacion as $a) {
            \Log::debug("Eliminando ".$a->recepcion_id." ".$a->usuario_id);
            $a->delete();
        }

        if ($asignacion) {
            return ["status"=>"success", "recepcion_id"=>$recepcion->recepcion_id];
        } else {
            return ["status"=>"error", "msg"=>"Se ha producido un problema al intentar desvincular el usuario."];
        }

    }

    static function setRecepcionUsuario($recepcionId, Request $req) {

        $recepcion = RecepcionModel::find($recepcionId);
        $usuario = UsuarioModel::find($req->input("usuarioId"));
        if (!$recepcion || !$usuario) {
            return ["status"=>"error", "msg"=>"Invocación inconsistente."];
        }

        $asignacion = new RecepcionUsuarioModel();
        $asignacion->recepcion_id = $recepcion->recepcion_id;
        $asignacion->ejecucion_usuario_id = $usuario->usuario_id;
        $asignacion->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
        $asignacion->registro_fecha = date("Y-m-d H:i:s");
        $asignacion->vigencia = 1;
        if ($asignacion->save()) {
            return ["status"=>"success", "recepcion_id"=>$recepcion->recepcion_id];
        } else {
            return ["status"=>"error", "msg"=>"Se ha producido un error."];
        }

    }

    static function setEstado($recepcionId, Request $req) {

        $status = $req->input("status");

        if (!$status || $status != 'end' || !$recepcionId) {
            return ["status"=>"Error", "msg"=>"Invocación inconsistente."];
        }

        $recepcion = RecepcionModel::find($recepcionId);

        if (!$recepcion) {
            return ["status"=>"Error", "msg"=>"Invocación inconsistente."];
        }

        $estado = RecepcionEstadoModel::where('nombre', '=', 'REVISIÓN EJECUTADA')->get()->first();
        $recepcion->recepcion_estado_id = ($estado?$estado->recepcion_estado_id:null);
        if ($recepcion->save()) {
            return ["status"=>"success"];
        } else {
            return ["status"=>"error", "msg"=>"Error al intentar actualizar el estado de la recepción."];
        }

    } 

    static function getRecepcionRevisionObservacion($recepcionId, Request $req) {

        if (!$recepcionId) {
            return ["status"=>"error", "msg"=>"Invocación inconsistente.(A)"];
        }

        $recepcion = RecepcionModel::find($recepcionId);

        if (!$recepcion) {
            return ["status"=>"error", "msg"=>"Invocación inconsistente. (B)"];
        }
        
        $comentario = RecepcionRevisionComentarioModel::where("recepcion_id", "=", $recepcionId)->get();
        $html = '';
        foreach($comentario as $c) {
            $usuario = UsuarioModel::find($c->usuario_id);
            $usuario->persona = PersonaModel::find($usuario->persona_id);
            $registro_fecha = date("d/m/Y H:i:s", strtotime($c->registro_fecha));
            $html.='
                <tr>
                    <td><b>'.$c->comentario.'</b></td>
                    <td width="20%">'.($usuario?$usuario->persona->nombres.' '.$usuario->persona->paterno.' '.$usuario->persona->materno : 'INDETERMINADO').'</td>
                    <td width="20%">'.$registro_fecha.'</td>
                </tr>';
        }

        return [
            "status"=>"success",
            "msg"=>(!count($comentario)?'<tr></td colspan="3">No se han encontrado observaciones.</td></tr>':''),
            "html"=>$html,
        ];
        
    }

    static function setRecepcionRevisionObservacion($recepcionId, Request $req) {

        \Log::debug("Recepcion Id ".$recepcionId);

        if (!$recepcionId) {
            return ["status"=>"error", "msg"=>"Invocación incosistente. (A)"];
        }

        $recepcion = RecepcionModel::find($recepcionId);
        if (!$recepcion) {
            return ["status"=>"error", "msg"=>"Invocación incosistente. (B)"];
        }

        $comentario = new RecepcionRevisionComentarioModel();
        $comentario->recepcion_id = $recepcionId;
        $comentario->comentario = $req->input("comentario");
        $comentario->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
        $comentario->registro_fecha = date("Y-d-m H:i:s");
        \Log::debug($comentario);
        if ($comentario->save()) {
            return ["status"=>"success"];
        } else {
            return ["status"=>"error", "msg"=>"Se ha producido un problema con el registro del nuevo comentario."];
        }

    }

}
