<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\UsuarioModel;
use App\Models\ItemModel;
use App\Models\ItemTipoModel;
use App\Models\ItemServicioModel;
use App\Models\PrecioListaModel;
use App\Models\PrecioListaItemModel;
use App\Models\FaenaModel;
use App\Models\FaenaTurnoModel;
use App\Models\FaenaParametroModel;
use App\Models\PersonaModel;
use App\Models\ComunaModel;
use App\Models\MandanteModel;
use App\Models\TurnoProduccionModel;
use App\Models\TemporeroModel;

class ItemController extends Controller
{
    
    static function set(Request $req) {

        if (!isset($_SESSION["user_session"])) {
            return ['status'=>'closed', 'msg'=>'Sesión de usuario finalizada'];
        }

        $servicios = $req->input("item");
        //\Log::debug($servicios);
        $form = (object)form_parser($req->input("item"));
        //$servicio = (object)form_parser($req->input("servicio"));

        \Log::debug("FORM ".json_encode($form));

        if (
            !isset($form->tipo) || !$form->tipo ||
            !isset($form->nombre) || !$form->nombre ||
            !isset($form->valor)
            ) {

            return ["status"=>"error", "msg"=>"Los campos marcados con asterisco (*) son obligatorios."];

        }

        $item = new ItemModel();
        $item->item_tipo_id = $form->tipo;
        $item->nombre = strtoupper($form->nombre);
        $item->descripcion = $form->descripcion;
        $item->registro_fecha = date("Y-m-d H:i:s");
        $item->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
        $item->vigencia = 1;

        if ($item->save()) {

            \Log::debug($item->item_id);
            foreach($form->servicio as $s) {
                $servicio = new ItemServicioModel();
                $servicio->item_id = $item->item_id;
                $servicio->servicio_id = $s;
                $servicio->save();
            }

            return ["status"=>"success", "item_id"=>$item->item_id];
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
                ->join('carmaint_manager.ge_faena_turno', 'ge_turno_produccion.faena_turno_id', 'ge_faena_turno.faena_turno_id') 

                ->join('carmaint_manager.ge_temporero', 'ge_turno_produccion.temporero_id', 'ge_temporero.temporero_id') 
                ->join('carmaint_person.pe_persona', 'ge_temporero.persona_id', 'pe_persona.persona_id')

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
            $unitario_total+= ($p->nulo_estado?0:$p->produccion_unitaria);
            $kilo_total+= ($p->nulo_estado?0:$p->produccion_kilo);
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

    static function getBusqueda(Request $req) {

        //if (!isset($_SESSION["recepcion_edit_id"]) || !isset($_SESSION["recepcion_servicio_edit_id"])) {
        //    return ['status'=>'error', 'msg'=>'Invocación inconsistente (1).'];
        //}        

        $presupuesto_flag = $req->input('presupuestoFlag');
        $recepcion_id = isset($_SESSION["recepcion_edit_id"])?$_SESSION["recepcion_edit_id"]:null;
        $recepcion_servicio_id = isset($_SESSION["recepcion_servicio_edit_id"])?$_SESSION["recepcion_servicio_edit_id"]:null;
        $servicio_id = $req->input('servicioId');

        $txt = $req->input('txt');
        \Log::debug("TXT ".$txt);

        $item =
            ItemModel::
                selectRaw('
                    ga_servicio.nombre servicio_nombre,
                    ge_item.item_id item_id,
                    ge_item.item_tipo_id item_tipo_id,
                    ge_item.nombre nombre,
                    ge_item.descripcion descripcion,
                    ge_item.registro_fecha registro_fecha,
                    ge_item.usuario_id usuario_id,
                    ge_item_tipo.etiqueta_clase etiqueta_clase,
                    pe_persona.nombres usuario_nombres,
                    pe_persona.paterno usuario_paterno,
                    pe_persona.materno usuario_materno
                ')
                ->leftJoin("carmaint_garage.ga_servicio", "ga_servicio.servicio_id", "ge_item.servicio_id")
                ->leftJoin("carmaint_authorization.au_usuario", "ge_item.usuario_id", "au_usuario.usuario_id")
                ->leftJoin("carmaint_person.pe_persona", "au_usuario.persona_id", "pe_persona.persona_id")
                ->leftJoin("carmaint_manager.ge_item_tipo", "ge_item.item_tipo_id", "ge_item_tipo.item_tipo_id")
                ->whereRaw("UPPER(ge_item.nombre) LIKE '%".strtoupper($txt)."%'")
                ->get();

        $html = '';
        
        \Log::debug("Resultados  ".count($item));
        foreach($item as $i) {
            $precio_lista = PrecioListaItemModel::
                where("item_id", "=", $i->item_id)
                ->where("precio_lista_id", "=", 1)
                ->get()
                ->first();
            $itemTipo = ItemTipoModel::find($i->item_tipo_id);
            $html.='
                <tr>
                    <td>#'.$i->item_id.'</td>
                    <td>'.$i->nombre.'<br><span class="badge badge-'.$itemTipo->etiqueta_clase.'">'.$itemTipo->nombre.'</span></td>
                    <td align="right">
                        '.(isset($usuario->accesos["Bandeja de trabajo/Visualizar totales"])?
                            '<b>$'.number_format(($precio_lista?$precio_lista->valor:$item->valor), 0, ',', '.').'</b>':'').'
                    </td>
                    <td width="20%">
                        <input type="number" class="form-control" id="presupuesto_cantidad_'.$i->item_id.'" name="presupuesto_cantidad_'.$i->item_id.'" value="1" onfocus="this.select();" onkeyup="if ($(this).val()<1) { $(this).val(1); }" onchange="if ($(this).val()<1) { $(this).val(1); }">
                    </td>
                    <td width="1%">
                        <button type="button" class="btn btn-sm btn-success" onclick="'.(!$presupuesto_flag?'addServicioItem(\''.$i->item_id.'\', \''.$recepcion_id.'\', \''.$recepcion_servicio_id.'\');':'addPresupuestoItem(\''.$i->item_id.'\', $(\'#presupuesto_cantidad_'.$i->item_id.'\').val());').'"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="M120-320v-80h280v80H120Zm0-160v-80h440v80H120Zm0-160v-80h440v80H120Zm520 480v-160H480v-80h160v-160h80v160h160v80H720v160h-80Z"/></svg></button>
                    </td>
                </tr>';

        }

        \Log::debug($html);
        if (count($item) == 0) {
            $html='
                <tr>
                    <td>Sin coincidencias</td>
                </tr>';
        }

        return ['status'=>'success', 'html'=>$html];

    }

    static function getBusqueda2(Request $req) {

        $txt = $req->input('txt');

        \Log::debug("TXT ".$txt);

        $item =
            ItemModel::
                selectRaw('
                    ga_servicio.nombre servicio_nombre,
                    ge_item.item_id item_id,
                    ge_item.nombre nombre,
                    ge_item.descripcion descripcion,
                    ge_item.registro_fecha registro_fecha,
                    ge_item.usuario_id usuario_id,
                    pe_persona.nombres usuario_nombres,
                    pe_persona.paterno usuario_paterno,
                    pe_persona.materno usuario_materno
                ')
                ->leftJoin("carmaint_garage.ga_servicio", "ga_servicio.servicio_id", "ge_item.servicio_id")
                ->leftJoin("carmaint_authorization.au_usuario", "ge_item.usuario_id", "au_usuario.usuario_id")
                ->leftJoin("carmaint_person.pe_persona", "au_usuario.persona_id", "pe_persona.persona_id")
                ->whereRaw("UPPER(ge_item.nombre) LIKE '%".strtoupper($txt)."%'")
                ->get();

        $html = '';
        foreach($item as $i) {
            \Log::debug("Item ".$i->item_id);
            $precio_lista = PrecioListaItemModel::
                where("item_id", "=", $i->item_id)
                ->where("precio_lista_id", "=", 1) // precio lista VENTA PUBLICO
                ->orderBy("registro_fecha", "DESC")
                ->get();
            \Log::debug($precio_lista);
            $html.='3
                <tr>
                    <td>#'.$i->item_id.'</td>
                    <td>'.$i->nombre.'</td>
                    <td align="right"><b>$'.number_format((count($precio_lista)?$precio_lista[0]->valor:0), 0, ',', '.').'</b></td>
                    <td width="20%">
                        <input type="number" class="form-control" id="presupuesto_cantidad_'.$i->item_id.'" name="presupuesto_cantidad_'.$i->item_id.'" value="1" onfocus="this.select();" onkeyup="if ($(this).val()<1) { $(this).val(1); }" onchange="if ($(this).val()<1) { $(this).val(1); }">
                    </td>
                    <td width="1%">
                        <button type="button" class="btn btn-sm btn-success" onclick="addPresupuestoItem2(\''.$i->presupuesto_id.'\', \''.$i->item_id.'\', $(\'#presupuesto_cantidad_'.$i->item_id.'\').val())"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="M120-320v-80h280v80H120Zm0-160v-80h440v80H120Zm0-160v-80h440v80H120Zm520 480v-160H480v-80h160v-160h80v160h160v80H720v160h-80Z"/></svg></button>
                    </td>
                </tr>';

        }

        if (count($item) == 0) {
            $html='
                <tr>
                    <td>Sin coincidencias</td>
                </tr>';
        }

        return ['status'=>'success', 'html'=>$html];

    }

    static function showNuevo() {

        $form = FormController::getItemForm();
        return view('item-new', ['selection' => 'admin', "form"=>$form]);

    }

    static function unsetItem($item_id, Request $req) {

        $item = ItemModel::find($item_id);

        if ($item) {
            if ($item->delete()) {
                return ["status"=>"success"];
            } else {
                return ["status"=>"error", "msg"=>"Se ha producido un problema al intentar eliminar el registro: El item seleccionado puede estar en uso."];
            }
        } else {
            return ["status"=>"error", "msg"=>"Se ha producido un problema al intentar eliminar el registro: Invocación inconsistente."];
        }

    }

    static function searchItem(Request $req) {

        \Log::debug("TXT ".$req->input('txt'));
        $item =
            ItemModel::
                whereRaw("UPPER(TRIM(nombre)) LIKE '%".trim(strtoupper($req->input('txt')))."%'")
                ->orderBy('nombre', 'ASC')
                ->get();

        $html = '';

        foreach($item as $i) {  
            $html.='
                <tr>
                    <td>'.$i->item_id.'</td>
                    <td>'.$i->nombre.'<br><small>'.$i->descripcion.'</small></td>
                    <td width="1%">
                        <button type="button" class="btn btn-primary" title="Agregar servicio / Producto" onclick="addRecepcionItem(\''.$item->item_id.'\');">
                            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="M713-600 600-713l56-57 57 57 141-142 57 57-198 198ZM200-120v-640q0-33 23.5-56.5T280-840h240v80H280v518l200-86 200 86v-278h80v400L480-240 200-120Zm80-640h240-240Z"/></svg>
                        </button>
                    </td>
                </tr>';
        }

        return ['status'=>'success', 'html'=>$html];

    }

}

