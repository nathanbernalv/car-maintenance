<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use File;

use Spatie\LaravelPdf\Facades\Pdf;

use App\Models\UsuarioModel;
use App\Models\FaenaModel;
use App\Models\PresupuestoModel;
use App\Models\PresupuestoAprobacionModel;
use App\Models\PresupuestoTipoModel;
use App\Models\ProcedimientoTiempoModel;
use App\Models\PresupuestoItemModel;
use App\Models\PresupuestoItemImagenModel;
use App\Models\PresupuestoItemObservacionModel;
use App\Models\PresupuestoImagenModel;
use App\Models\RecepcionModel;
use App\Models\RecepcionItemModel;
use App\Models\RecepcionEstadoModel;
use App\Models\RecepcionCheckImagenModel;
use App\Models\PersonaModel;
use App\Models\PersonaContactoModel;
use App\Models\FabricanteModel;
use App\Models\FabricanteModeloModel;
use App\Models\MovilModel;
use App\Models\ItemModel;
use App\Models\ItemTipoModel;
use App\Models\PrecioListaItemModel;
use App\Http\Controllers\FormController;

class PresupuestoController extends Controller
{
    static function addItem($item_id, $cantidad, Request $req) {

        \Log::debug(__METHOD__);

        $item = ItemModel::find($item_id);

        \Log::debug($item);

        $detail = [];
        if (isset($_SESSION["presupuesto_detail"])) {
            $detail = $_SESSION["presupuesto_detail"];
        }

        \Log::debug("Cant items ".count($detail));

        if ($item) {
            $precio_lista = PrecioListaItemModel::where('item_id', '=', $item->item_id)->get()->first();
            $detail[] = 
                [
                    "item_id"=>$item_id,
                    "cantidad"=>$cantidad,
                    "nombre"=>strtoupper($item->nombre),
                    "precio"=>($precio_lista)?$precio_lista->valor:0,
                ];
            $_SESSION["presupuesto_detail"] = $detail;
            return ['status'=>'success'];
        } else {
            return ['status'=>'error'];
        }

    }

    static function getItem($presupuesto_id, Request $req) {

        $accesos = get_accesos( decode($_SESSION["user_session"], env('AGRO_KEY')) );

        $txt = $req->input("txt");

        $item = PresupuestoItemModel::where('presupuesto_id', "=", $presupuesto_id)->get();
        $total = 0;
        $html = '';

        foreach ($item as $k=>$i) {

            $it = ItemModel::find($i->item_id);
            \Log::debug("Item tipo ".$it->item_tipo_id);
            $itemTipo = ItemTipoModel::find($it->item_tipo_id);
            $html.='
                <tr>
                    <td '.($i->nulo_flag?' style="text-decoration:line-through; text-color: gray"':'').'>'.$i->presupuesto_item_id.'</td>
                    <td '.($i->nulo_flag?' style="text-decoration:line-through; text-color: gray"':'').'>'.$it->nombre.' <span class="badge badge-'.$itemTipo->etiqueta_clase.'">'.$itemTipo->nombre.'</span></td>
                    <td '.($i->nulo_flag?' style="text-decoration:line-through; text-color: gray"':'').'>'.number_format($i->item_cantidad, 0, ',', '.').'</td>
                    <td '.($i->nulo_flag?' style="text-decoration:line-through; text-color: gray"':'').' align="right">


                        <div class="input-group mb-3" id="item_edit_'.$i->presupuesto_item_id.'">

                            <span id="price_action_'.$i->presupuesto_item_id.'">
                                <span id="price_'.$i->presupuesto_item_id.'" data-type="1">
                                    $'.number_format($i->item_unidad_valor, 0, ',', '.').'
                                </span>
                                <a href="#" onclick="
                                    $(\'#price_action_'.$i->presupuesto_item_id.'\').css(\'display\', \'none\');
                                    $(\'#price_edit_'.$i->presupuesto_item_id.'\').css(\'display\', \'block\');
                                    $(\'#price_edit_'.$i->presupuesto_item_id.'\').focus();
                                    getRecepcionItemPrice(\''.$i->presupuesto_item_id.'\', \'item_value_edit_'.$i->presupuesto_item_id.'\');
                                    return false;
                                    "><i class="fa fa-edit"></i></a>
                            </span>

                            <span style="display:none" id="price_edit_'.$i->presupuesto_item_id.'" >
                                <input type="number" data-id="2" class="form-control" value="'.$i->item_unidad_valor.'" name="item_value_edit_'.$i->presupuesto_item_id.'" onfocus="this.select()" style="width: 100px;" onchange="if ($(this).val() < 0) { $(this).val(\'0\'); }" onkeyup="">
                                <a href="#" onclick="
                                    setPresupuestoItemPrice(\''.$i->presupuesto_item_id.'\', $(\'input[name=item_value_edit_'.$i->presupuesto_item_id.']\').val());
                                    $(\'#price_edit_'.$i->presupuesto_item_id.'\').css(\'display\', \'none\');
                                    $(\'#price_action_'.$i->presupuesto_item_id.'\').css(\'display\', \'block\');
                                    return false;
                                ">
                                <i class="fa fa-check"></i></a>
                                <a href="#" onclick="
                                    $(\'#price_edit_'.$i->presupuesto_item_id.'\').css(\'display\', \'none\');
                                    $(\'#price_action_'.$i->presupuesto_item_id.'\').css(\'display\', \'block\');
                                    getRecepcionItemPrice(\''.$i->presupuesto_item_id.'\', \'price_'.$i->presupuesto_item_id.'\');
                                    return false;
                                "><i class="fa fa-window-close"></i></a>
                            </span>

                        </div>

                        
                        <!--<span ondblclick="$(\'#item_edit_'.$i->presupuesto_item_id.'\').css(\'display\', \'block\'); $(\'#item_edit_'.$i->presupuesto_item_id.'\').focus();">'.(isset($accesos['Bandeja de trabajo/Visualizar totales'])?'<b>$'.number_format($i->item_unidad_valor, 0, ',', '.').'</b>':'-').'</span>-->

                        </td>
                    <td '.($i->nulo_flag?' style="text-decoration:line-through; text-color: gray"':'').' align="right">
                        '.(isset($accesos['Bandeja de trabajo/Visualizar totales'])?'<b>$'.number_format($i->item_unidad_valor*$i->item_cantidad, 0, ',', '.').'</b>':'-').'
                    </td>
                    <td '.($i->nulo_flag?' style="text-decoration:line-through; text-color: gray"':'').' align="center">HH <input type="checkbox" value="1" '.($i->hh_flag == 1?'checked':'').' name="hh_'.$i->presupuesto_item_id.'" onchange="setPresupuestoItemFlag(\''.$i->presupuesto_item_id.'\', \'h\', ($(this).prop(\'checked\')?1:0));" '.($i->nulo_flag?'disabled':'').'></td>
                    <td '.($i->nulo_flag?' style="text-decoration:line-through; text-color: gray"':'').' align="center">Comp. <input type="checkbox" value="1" '.($i->componente_flag == 1?'checked':'').' name="componente_'.$i->presupuesto_item_id.'" onchange="setPresupuestoItemFlag(\''.$i->presupuesto_item_id.'\', \'c\', ($(this).prop(\'checked\')?1:0));" '.($i->nulo_flag?'disabled':'').'></td>
                    <td width="1%">
                        '.(!$i->nulo_flag?
                            '<button type="button" class="btn btn-sm btn-danger" onclick="if (confirm(\'¿Está seguro de anular este servicio / producto?\')) { unsetPresupuestoItem2(\''.$i->presupuesto_id.'\', \''.$i->presupuesto_item_id.'\'); }"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="M280-120q-33 0-56.5-23.5T200-200v-520h-40v-80h200v-40h240v40h200v80h-40v520q0 33-23.5 56.5T680-120H280Zm400-600H280v520h400v-520ZM360-280h80v-360h-80v360Zm160 0h80v-360h-80v360ZM280-720v520-520Z"/></svg></button>':
                            '<button type="button" class="btn btn-sm" title="Recuperar" onclick="if (confirm(\'¿Está seguro de recueprar el ítem seleccionado?\')) { onPresupuestoItem2(\''.$i->presupuesto_id.'\', \''.$i->presupuesto_item_id.'\'); }" >
                                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="M440-320h80v-166l64 62 56-56-160-160-160 160 56 56 64-62v166ZM280-120q-33 0-56.5-23.5T200-200v-520h-40v-80h200v-40h240v40h200v80h-40v520q0 33-23.5 56.5T680-120H280Zm400-600H280v520h400v-520Zm-400 0v520-520Z"/></svg>
                            </button>'
                        ).'
                    </td>
                </tr>';

            $total+= (!$i->nulo_flag?$i->item_unidad_valor*$i->item_cantidad:0);

        }

        if (isset($accesos['Bandeja de trabajo/Visualizar totales'])) {
            $html.='
                <tr style="background: #dcccc2;">
                    <td colspan="4"><b>Total</b></td>
                    <td align="right"><b>$'.number_format($total, 0, ',', '.').'</b></td>
                    <td colspan="3">&nbsp;</td>
                </tr>';
        }

        return ['status'=>'success', 'html'=>$html];

    }

    static function getItemList($presupuesto_id, $borrador_flag, Request $req) {

        \Log::debug(__METHOD__.' - Presupuesto ID '.$presupuesto_id);

        $txt = $req->input("txt");

        \Log::debug('Listando items / txt '.$txt);

        $html = '';
        $detail = [];

        if ($presupuesto_id && $presupuesto_id != 'null') {
            return PresupuestoController::getItem($presupuesto_id, $req);
        } else if (isset($_SESSION["presupuesto_detail"])) {
            $detail = $_SESSION["presupuesto_detail"];
        }

        \Log::debug($detail);
        $total = 0;
        foreach($detail as $k=>$d) {

            \Log::debug($d);

            if (!$txt || ($txt && strpos(strtoupper(trim($d["nombre"])), strtoupper(trim($txt))) !== false)) {

                $html.='
                    <tr>
                        <td>'.$d["item_id"].'</td>
                        <td>'.$d["nombre"].'</td>
                        <td>'.number_format(($d["cantidad"]?$d["cantidad"]:0), 0, ',', '.').'</td>
                        <td align="right">
                            '.(isset($usuario->accesos['Bandeja de trabajo/Visualizar totales'])?'<b>$'.number_format($d["precio"], 0, ',', '.').'</b>':'-').'
                        </td>
                        <td align="right">
                            '.(isset($usuario->accesos['Bandeja de trabajo/Visualizar totales'])?'<b>$'.number_format($d["precio"]*$d["cantidad"], 0, ',', '.').'</b>':'-').'
                        </td>
                        <td align="center">HH <input type="checkbox" value="1" checked name="hh_'.$k.'"></td>
                        <td align="center">Comp. <input type="checkbox" value="1" checked name="componente_'.$k.'"></td>
                        <td width="1%">
                            <button type="button" class="btn btn-sm btn-danger" onclick="unsetPresupuestoItem(\''.$d["item_id"].'\', \''.$k.'\');"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="M280-120q-33 0-56.5-23.5T200-200v-520h-40v-80h200v-40h240v40h200v80h-40v520q0 33-23.5 56.5T680-120H280Zm400-600H280v520h400v-520ZM360-280h80v-360h-80v360Zm160 0h80v-360h-80v360ZM280-720v520-520Z"/></svg></button>
                        </td>
                    </tr>';
                $total+=$d["precio"];
            }

        }

        if (isset($usuario->accesos['Bandeja de trabajo/Visualizar totales'])) {
            $html.='
                <tr>
                    <td colspan="4"><b>Total</b></td>
                    <td align="right"><b>$'.number_format($total, 0, ',', '.').'</b></td>
                </tr>';
        }

        return ['status'=>'success', 'html'=>$html];

    }

    static function setItem(Request $req) {

        if (!isset($_SESSION["presupuesto_edit_id"]) || !$_SESSION["presupuesto_edit_id"]) {
            return ["status"=>"error", "msg"=>"Invocación inconsistente (1)."];
        }

        $presupuesto_id = $_SESSION["presupuesto_edit_id"];
        $item_id = $req->input('item_id');
        $cantidad = $req->input('cantidad');

        $item = ItemModel::find($item_id);
        $precio_lista =
            PrecioListaItemModel::
                where('item_id', '=', $item_id)
                ->orderBy('registro_fecha', 'DESC')
                ->get()
                ->first();

        $presupestoItem = new PresupuestoItemModel();
        $presupestoItem->presupuesto_id = $presupuesto_id;
        $presupestoItem->item_id = $item_id;
        $presupestoItem->item_cantidad = $cantidad;
        $presupestoItem->item_unidad_valor = $precio_lista->valor;
        $presupestoItem->registro_fecha = date('Y-m-d H:i:s');
        $presupestoItem->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
        $presupestoItem->vigencia = 1;

        if (!$presupestoItem->save()) {
            return ["status"=>"error", "msg"=>"Se ha producido un error al agregar nuevo item."];
        }

        return ["status"=>"success", "presupuesto_id"=>$presupuesto_id];

    }

    static function setItemFlag(Request $req) {

        \Log::debug('Check '.$req->input('presupuesto_item_id'));
        \Log::debug('Check '.$req->input('check'));

        $presupuesto_item_id = $req->input('presupuesto_item_id');
        $item = PresupuestoItemModel::find($presupuesto_item_id);
        $flag = $req->input('flag');
        $check = $req->input('check');

        if (!$item || !$_SESSION['presupuesto_edit_id'] || $_SESSION['presupuesto_edit_id'] != $item->presupuesto_id) {
            return ['status'=>"error", 'msg'=>'Invocación inconsistente (1).'];
        }

        \Log::debug('Check '.$check);

        if ($flag == 'h') {
            $item->hh_flag = $check ? 1:0;
        } else if ($flag == 'c') {
            $item->componente_flag = $check ? 1:0;
        }

        if ($item->save()) {
            return ['status'=>'success', 'presupuesto_id'=>$item->presupuesto_id];
        } else {
            return ['status'=>'error', 'msg'=>'Invocación inconsistente (2).'];
        }

    }

    static function unsetItem($item_id, $index, Request $req) {

        \Log::debug("Item_id ".$item_id." ".$index);

        $html = '';
        $detail = [];

        if (isset($_SESSION["presupuesto_detail"])) {
            $detail = $_SESSION["presupuesto_detail"];
        }

        if (isset($detail[$index]["item_id"]) && $detail[$index]["item_id"] == $item_id) {
            if ((count($detail)>1 && array_splice($detail, $index, $index)) || array_pop($detail)) {
                $_SESSION["presupuesto_detail"] = $detail;
            }
        } else {
            return ['status'=>'success', 'msg'=>'Invocación inconsistente.'];
        }

        return ['status'=>'success'];

    }

    static function setPresupuesto(Request $req) {

        if (!isset($_SESSION["user_session"])) {
            return ["closed"=>"error", "msg"=>"Sesión finalizada"];
        }

        if (!isset($_SESSION["presupuesto_detail"])) {
            return ["status"=>"error", "msg"=>"No se han encontrado servicios en el detalle (NO_DETAIL)"];
        }

        $detalle = $_SESSION["presupuesto_detail"];
        if (!count($detalle)) {
            return ["status"=>"error", "msg"=>"No se han encontrado servicios en el detalle (COUNT)"];
        }


        $presupuesto_in = (object)form_parser($req->input('presupuesto'));

        if ($presupuesto_in->descuento == '' || !$presupuesto_in->observacion || !$presupuesto_in->descripcion) {
            return ["status"=>"error", "msg"=>"Los datos de encabezado son obligatorios (*)"];
        }

        $presupuesto_secuencia = PresupuestoModel::where('recepcion_id', '=', $req->input('recepcionId'))->max('secuencia');

        $presupuesto = new PresupuestoModel();
        $presupuesto->presupuesto_tipo_id = $req->input('presupuestoTipo')?$req->input('presupuestoTipo'):PresupuestoTipoModel::where('nombre', '=', 'PRE-INFORME')->get()->first()->presupuesto_tipo_id;
        $presupuesto->recepcion_id = $req->input('recepcionId');
        $presupuesto->descripcion = $presupuesto_in->descripcion;
        $presupuesto->secuencia = $presupuesto_secuencia + 1;
        $presupuesto->registro_fecha = date('Y-m-d H:i:s');
        $presupuesto->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
        $presupuesto->observacion = $presupuesto_in->observacion;
        $presupuesto->descuento_porcentual = $presupuesto_in->descuento;
        $presupuesto->borrador_flag = 1;

        foreach($presupuesto_in as $k=>$p) {
            \Log::debug($k." = ".$p);
        }

        if ($presupuesto->save()) {

            \Log::debug("Items ".count($detalle));
            \Log::debug("Detalle ".json_encode($presupuesto_in));

            foreach($detalle as $k=>$d) {

                \Log::debug(
                    "K ".$k
                    ." - HH ".(isset($presupuesto_in->{'hh_'.$k})?$presupuesto_in->{'hh_'.$k}:"X").
                    " COMP ".(isset($presupuesto_im->{'componente_'.$k})?$presupuesto_in->{'componente_'.$k}:"X"));

                $item = new PresupuestoItemModel();
                $item->presupuesto_id = $presupuesto->presupuesto_id;
                $item->item_id = $d['item_id'];
                $item->item_cantidad = $d['cantidad'];
                $item->item_unidad_valor = $d['precio'];
                $item->hh_flag = isset($presupuesto_in->{'hh_'.$k}) ? 1:0;
                $item->componente_flag = isset($presupuesto_in->{'componente_'.$k}) ? 1:0;
                $item->registro_fecha = date("Y-m-d H:i:s");
                $item->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
                $item->vigencia = 1;
                \Log::debug("Guardando: [".$item->item_id."] ".$item->hh_flag."/".$item->componente_flag);
                $item->save();
    
            }

            if (isset($_SESSION["presupuesto_tmp_files"])) {

                $files = $_SESSION["presupuesto_tmp_files"];

                foreach($files as $f) {
                    $imagen = new PresupuestoImagenModel();
                    $imagen->presupuesto_id = $presupuesto->presupuesto_id;
                    $imagen->archivo = file_get_contents(env('HOME_APP')."/storage/tmp/".trim($f));
                    $imagen->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));;
                    $imagen->save();
                }

                $_SESSION["presupuesto_tmp_files"] = null;
            }

            $_SESSION["presupuesto_detail"] = null;
            return ["status"=>"success"];

        } else {
            
            return ["status"=>"error", "msg"=>"Se ha producido un error al intentar guardar el presupuesto."];

        }

    }

    static function getPresupuestoRecepcion($recepcion_id, Request $req) {

        if (!$usuario = AuthenticationController::sessionUser()) {
            return redirect('/login');
        }

        $html='';
        \Log::debug("Recuperando presupuestos para recepcion ".$recepcion_id);
        $presupuesto = PresupuestoModel::where('recepcion_id', '=', $recepcion_id)->orderBy('registro_fecha', 'DESC')->get();

        foreach($presupuesto as $k=>$p) {
            $presupuesto->total = 0;
            $item =
                PresupuestoItemModel::
                    where('presupuesto_id', '=', $p->presupuesto_id)
                    ->where('nulo_flag', '=', 0)
                    ->get();
            \Log::debug($item);
            foreach ($item as $i) {
                $presupuesto[$k]->total+= $i->item_unidad_valor * $i->item_cantidad;
            }
        }

        foreach($presupuesto as $k=>$p) {

            $items_hh = getHH($p->presupuesto_id);

            \Log::debug(array_keys($items_hh));

            foreach($items_hh as $it) {
                \Log::debug($it['interval']);
            }
/*            $meses = $interval->format('%M');
            $dias = $interval->format('%D');
            $horas = $interval->format('%H');
            $minutos = $interval->format('%I');
            $segundos = $interval->format('%s');

            $interval_txt = '';

            if ($meses > 0) {
                $interval_txt.= $meses.' meses ';
            }
            if ($dias > 0) {
                $interval_txt.= $dias.' días ';
            }
            if ($horas > 0) {
                $interval_txt.= $horas.' horas ';
            }
            if ($minutos > 0) {
                $interval_txt.= $minutos.' minutos ';
            }
            if ($segundos > 0) {
                $interval_txt.= $segundos.' segundos ';
            }
*/
            $aprobacion = 
                PresupuestoAprobacionModel::
                    where('presupuesto_id', '=', $p->presupuesto_id)
                    ->where('aprobado_flag', '=', 1)
                    ->get();

            $presupuesto[$k]->usuario = UsuarioModel::find($p->usuario_id);
            $presupuesto[$k]->usuario->persona = PersonaModel::find($presupuesto[$k]->usuario->persona_id);
            $html.='
                <tr '.(count($aprobacion)?'style="background:#aedaa0;"':"").'>
                    <td>
                        <b>#'.$p->recepcion_id."-".$p->secuencia.'</b><br>
                        <spall>('.$p->presupuesto_id.')</small>
                        './*($interval->invert == 0 ?
                        '<br><span class="text text-danger">
                            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="M480-120q-138 0-240.5-91.5T122-440h82q14 104 92.5 172T480-200q117 0 198.5-81.5T760-480q0-117-81.5-198.5T480-760q-69 0-129 32t-101 88h110v80H120v-240h80v94q51-64 124.5-99T480-840q75 0 140.5 28.5t114 77q48.5 48.5 77 114T840-480q0 75-28.5 140.5t-77 114q-48.5 48.5-114 77T480-120Zm112-192L440-464v-216h80v184l128 128-56 56Z"/></svg>
                        </span>'.$interval_txt
                        :'').*/'
                    </td>
                    <th>'.date("d/m/Y H:i:s", strtotime($p->registro_fecha)).'</th>
                    '.(isset($usuario->accesos['Bandeja de trabajo/Visualizar totales'])?
                        '<td>
                            $'.number_format($p->total).'
                            '.
                                ($p->descuento_porcentual?
                                    '<span class="text text-danger">('.number_format( round( ($p->total*$p->descuento_porcentual)/100 ), 0, ',', '.' ).')'.$p->descuento_porcentual.'%</span><br>
                                        $'.number_format(round($p->total - round( ($p->total*$p->descuento_porcentual)/100 )), 0, ',', '.'):
                                    ''
                                )
                            .'
                        </td>':'<td>-</td>').'
                    <th class="text-right">'.
                    ($p->borrador_flag == 1?'<span class="badge badge-warning">Borrador</span>':'').
                    ($p->borrador_flag == 0?'<span class="badge badge-success">Impresa</span>':'').'
                    
                    </th>
                    <td><small>'.$p->usuario->persona->nombres.' '.$p->usuario->persona->paterno.'<br>'.date("d/m/Y H:i:s", strtotime($p->registro_fecha)).'</small></td>
                    <td width="1%"> 
                    <form method="post" action="'.url('/presupuesto-print').'/'.$p->presupuesto_id.'" target="_blank" id="form-presupuesto-actions">
                        <input type="hidden" name="_token" value="'.csrf_token().'" />
                        '.(
                            (isset($usuario->accesos['Recepción/Editar presupuesto']) ||
                            isset($usuario->accesos['Recepción/Editar presupuesto']) ||
                            isset($usuario->accesos['Recepción/Editar presupuesto']))?
                                '<label for="group-on">Agrupar</label><input type="radio" id="group-on" name="group" value="group" checked>
                                <label for="group-off">Mezclar</label><input type="radio" id="group-off" name="group" value="no-group">':'')
                        .'<table witdh="100%">
                            <tr>
                                <td>'.(
                                    isset($usuario->accesos['Recepción/Editar presupuesto'])?
                                        '<button class="btn btn-default" type="button"
                                            onclick="
                                                $(\'#form-presupuesto-actions\').prop(\'target\', \'_self\');
                                                $(\'#form-presupuesto-actions\').prop(\'action\', \''.url('/presupuesto-edit').'/'.$p->presupuesto_id.'\');
                                                $(\'#form-presupuesto-actions\').submit();"
                                            name="editar" >Editar</button>':''
                                ).'</td>
                                <td>'.(
                                    isset($usuario->accesos['Recepción/Imprimir pre-informe'])?
                                    '<button class="btn btn-warning" type="submit" name="preinforme" value="preinforme" >Preinforme</button>':''
                                ).'</td>
                                <td>'.(
                                    isset($usuario->accesos['Recepción/Imprimir cotización'])?
                                    '<button class="btn btn-info" type="submit" name="cotizacion" value="cotizacion" >Cotización</button>':''
                                ).'</td>
                                <td>'.(
                                    count($aprobacion)?
                                        (
                                            isset($usuario->accesos['Recepción/Imprimir informe'])?
                                                '<button class="btn btn-primary" type="submit" name="informe" value="informe" >Informe <i class="fa fa-print"></i></button>':''
                                        ):''
                                ).'</td>
                        </table>
                    </form>
                    </td>
                </tr>';

        }
        if (!count($presupuesto)) {
            $html='
            <tr>
                <td colspan="4">
                RECEPCI&Oacute;N SIN PRESUPUESTOS.
                </td>
            </tr>';
        }
        return ["status"=>"success", "html"=>$html];

    }

    static function genPresupuestoPrint($presupuesto_id, Request $req) {

        $presupuesto = $pr = PresupuestoModel::find($presupuesto_id);

        $presupuesto->recepcion = RecepcionModel::find($presupuesto->recepcion_id);
        $presupuesto->faena = FaenaModel::find($presupuesto->recepcion->faena_id);
        $presupuesto->responsable = PersonaModel::find($presupuesto->recepcion->responsable_persona_id);
        $presupuesto->responsable->contacto = PersonaContactoModel::where('persona_id', '=', $presupuesto->recepcion->responsable_persona_id)->orderBy('fecha_registro', 'DESC')->get()->first();
        $presupuesto->mandante = PersonaModel::find($presupuesto->recepcion->mandante_persona_id);
        $presupuesto->movil = MovilModel::find($presupuesto->recepcion->movil_id);
        $presupuesto->movil->modelo = FabricanteModeloModel::find($presupuesto->movil->fabricante_modelo_id);
        $presupuesto->movil->fabricante = FabricanteModel::find($presupuesto->movil->modelo->fabricante_id);
        $presupuesto->detail = PresupuestoItemModel::where("presupuesto_id", "=", $presupuesto_id)->where("nulo_flag", "=", 0)->orderBy('registro_fecha', 'ASC')->get();

        $total_sub = 0;

        foreach ($presupuesto->detail as $k=>$i) {
            $item = ItemModel::find($i->item_id);
            $presupuesto->detail[$k]->item = $item;
            $total_sub+= $i->item_cantidad * $i->item_unidad_valor;
        }

        $descuento = ($total_sub * $presupuesto->descuento_porcentual) / 100;
        $neto = $total_sub - $descuento;
        $iva = ($neto * 19) / 100;
        $total = $neto + $iva;

        $totales = [
            "total_sub" => $total_sub,
            "descuento" => $descuento,
            "neto" => $neto,
            "iva" => $iva,
            "total" => $total,
        ];

        // cáculos
        $fecha_in_dd = date("d", strtotime($presupuesto->registro_fecha));
        $fecha_in_mm = date("m", strtotime($presupuesto->registro_fecha));
        $fecha_in_YY = date("Y", strtotime($presupuesto->registro_fecha));
        $fecha_in = mktime(0,0,0,$fecha_in_mm, $fecha_in_dd, $fecha_in_YY);
        $fecha_out = mktime(0,0,0, date("m"), date("d"), date("Y"));
        $ss = $fecha_out - $fecha_in;
        $presupuesto->dias_taller = $ss / (60 * 60 * 24);

        $pr = PresupuestoModel::find($presupuesto->presupuesto_id);
        $pr->borrador_flag = 0;

        $pr->save();

        $recepcion = RecepcionModel::find($presupuesto->recepcion_id);
        $recepcion->recepcion_estado_id = RecepcionEstadoModel::where('nombre', '=', 'COTIZANDO')->get()->first()->recepcion_estado_id;
        $recepcion->save();

        $imagen = null;
        $file_list = [];

        if ($req->input('informe')) {

            $imagen = 
                PresupuestoModel::
                    selectRaw('ge_presupuesto_item_imagen.contenido contenido')
                    ->join('carmaint_manager.ge_presupuesto_item', 'ge_presupuesto_item.presupuesto_id', 'ge_presupuesto.presupuesto_id')
                    ->join('carmaint_manager.ge_presupuesto_item_imagen', 'ge_presupuesto_item_imagen.presupuesto_item_id', 'ge_presupuesto_item.presupuesto_item_id')
                    ->where('ge_presupuesto.presupuesto_id', '=', $presupuesto_id)
                    ->get();

            \Log::debug('IMG-Informe '.count($imagen));

            foreach($imagen as $i) {
                $file_name = env('HOME_APP')."/storage/tmp/".date("YmdHis")."_pdf";
                $file = $i->archivo;
                // escribir archivo
                file_put_contents($file_name, $i->contenido);
                $logo = File::get($file_name);
                // leer archivo
                $file_list[] = base64_encode($i->contenido);
            }

        } else {

            $imagen = PresupuestoImagenModel::where('presupuesto_id', '=', $presupuesto_id)->get();

            \Log::debug('IMG-Presupuesto '.count($imagen));

            foreach($imagen as $i) {
                $file_name = env('HOME_APP')."/storage/tmp/".date("YmdHis")."_pdf";
                $file = $i->archivo;
                // escribir archivo
                file_put_contents($file_name, $i->archivo);
                $logo = File::get($file_name);
                // leer archivo
                $file_list[] = base64_encode($i->archivo);
            }

        }

        \Log::debug(count($file_list));
        \Log::debug($presupuesto_id);

        $logo = File::get('/home/nathan/websites/carmaint/public/assets/img/maxpro_.png');
        $logo_base64 = base64_encode($logo);
        $pdf = null;
        \Log::debug('Button '.$req->input("informe"));
        if ($req->input("informe")) {
            $pdf = \PDF::loadView('print.print-informe', ["presupuesto"=>$presupuesto, "logo_base64"=>$logo_base64, "imagen"=>$file_list, "totales"=>$totales]);
            return $pdf->download('informe-presupuesto-'.$presupuesto_id.'-'.date('YmdHis').'.pdf');
        } else {
            $pdf = \PDF::loadView('print.print-presupuesto', ["presupuesto"=>$presupuesto, "logo_base64"=>$logo_base64, "imagen"=>$file_list, "totales"=>$totales]);
            return $pdf->download('presupuesto-'.$presupuesto_id.'-'.date('YmdHis').'.pdf');
        }

    }

    static function getPresupuestoSelect($recepcion_id, Request $req) {

        $presupuesto = PresupuestoModel::where("recepcion_id", "=", $recepcion_id)->orderBy('registro_fecha', 'DESC')->get();
        \Log::debug($presupuesto);
        $html = '';
        foreach($presupuesto as $p) {
            $usuario = UsuarioModel::find($p->usuario_id);
            $persona = PersonaModel::find($usuario->persona_id);
            $html.='<tr style=\'cursor:pointer\'><td>#'.$p->recepcion_id.'-'.$p->secuencia.'</td><td>'.$p->registro_fecha.'</td><td>'.$persona->nombres.' '.$persona->paterno.' '.$persona->materno.'</td></tr>';
        }
        if (!count($presupuesto)) {
            $html='<tr><td colspan="2">No hay presupuestos asociados.</td></tr>';
        }
        return ["status"=>"success", "html"=>$html];
    }

    static function edit($presupuesto_id, Request $req) {

        if (!AuthenticationController::sessionUser()) {
            return redirect('/login');
        }

        \Log::debug("Presupuesto #".$presupuesto_id);
        $presupuesto = PresupuestoModel::find($presupuesto_id);

        // PRESUPUESTO NO ENCONTRADO
        if (!$presupuesto) {

            $form = FormController::getRecepcionForm($req);
            return view('work', ['selection' => 'work', "form"=>$form]);

        }

        $form = FormController::getPresupuestoEditForm($presupuesto_id, $req);

        return view('car-budget-edit', ['selection' => 'work', "form"=>$form]);

    }

    static function unsetPresupuestoItem($presupuesto_item_id, Request $req) {
        \Log::debug("Presupuesto item ".$presupuesto_item_id);
        $item = PresupuestoItemModel::find($presupuesto_item_id);
        if ($item) {
            $item->nulo_flag = 1;
            $item->nulo_registro_fecha = date('Y-m-d H:i:s');
            $item->nulo_usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
            $item->save();
            //$item->delete();
            return ["status"=>"success"];
        } else {
            return ["status"=>"error", "msg"=>"Invocacion inconsistente."];
        }

    }

    static function onPresupuestoItem($presupuesto_item_id, Request $req) {
        \Log::debug("Presupuesto item ".$presupuesto_item_id);
        $item = PresupuestoItemModel::find($presupuesto_item_id);
        if ($item) {
            $item->nulo_flag = 0;
            $item->nulo_registro_fecha = date('Y-m-d H:i:s');
            $item->nulo_usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
            $item->save();
            //$item->delete();
            return ["status"=>"success"];
        } else {
            return ["status"=>"error", "msg"=>"Invocacion inconsistente."];
        }

    }

    static function unsetPresupuestoImg($presupuesto_imagen_id, Request $req) {

        $imagen = PresupuestoImagenModel::find($presupuesto_imagen_id);
        $presupuesto_id = $imagen->presupuesto_id;
        if ($imagen && $imagen->delete()) {
            return ['status'=>'success', 'presupuesto_id'=>$presupuesto_id];
        } else {
            return ['status'=>'error', 'msg'=>'Se ha producido un problema al intentar eliminar la imágen.'];
        }

    }

    static function setPresupuestoImg($presupuesto_id, Request $req) {

        $presupuesto = PresupuestoModel::find($presupuesto_id);
        if (!$presupuesto) {
            return ['status'=>'error', 'msg'=>'Invocación inconsistente.'];
        }

        $file_source = $_FILES['file']['tmp_name'];

        $imagen = new PresupuestoImagenModel();
        $imagen->presupuesto_id = $presupuesto_id;
        $imagen->archivo = file_get_contents($file_source);
        $imagen->registro_fecha = date('Y-m-d H:i:s');
        $imagen->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
        if ($imagen->save()) {
            return ["status"=>"success", "msg"=>""];
        } else {
            return ["status"=>"error", "msg"=>"Error al intentar guardar la imágen."];
        }
        
    }

    static function setPresupuestoAttr($presupuesto_id, Request $req) {

        \Log::debug("Attr ".$req->input('attr'));
        \Log::debug("Value ".$req->input('value'));

        $presupuesto = PresupuestoModel::find($presupuesto_id);

        if ($presupuesto) {

            $presupuesto->{$req->input('attr')} = $req->input('value');

            if ($presupuesto->save()) {
                return ['status'=>'success'];
            } else {
                return ['status'=>'error', 'msg'=>'Error al intentar actualizar el atributo del presupuesto.'];
            }

        } else {

            return ['status'=>'error', 'msg'=>'Invocación inconsistente.'];

        }

    }

    static function genPresupuesto($recepcion_id, Request $req) {

        $recepcion = RecepcionModel::find($recepcion_id);

        if (!$recepcion) {
            return ['status'=>'error', 'msg'=>'Invocación inconsistente.'];
        }

        $presupuesto_list = PresupuestoModel::where('recepcion_id', '=', $recepcion_id)->orderBy('secuencia', 'ASC')->get();

        $presupuesto = new PresupuestoModel();
        $presupuesto->presupuesto_tipo_id = $req->input('presupuestoTipo')?$req->input('presupuestoTipo'):PresupuestoTipoModel::where('nombre', '=', 'PRE-INFORME')->get()->first()->presupuesto_tipo_id;
        $presupuesto->recepcion_id = $recepcion_id;
        $presupuesto->descripcion = '';
        $presupuesto->secuencia = (count($presupuesto_list))?$presupuesto_list[count($presupuesto_list)-1]->secuencia + 1:1;
        $presupuesto->registro_fecha = date('Y-m-d H:i:s');
        $presupuesto->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
        $presupuesto->observacion = '';
        $presupuesto->descuento_porcentual = 0;
        $presupuesto->borrador_flag = 1;

        if ($presupuesto->save()) {

            $recepcionItem = RecepcionItemModel::where('recepcion_id', '=', $recepcion_id)->get();

            if (count($recepcionItem)) {

                foreach($recepcionItem as $ri) {

                    $presupuestoItem = new PresupuestoItemModel();
                    $precio = PrecioListaItemModel::where("item_id", "=", $ri->item_id)->where('precio_lista_id', '=', 1)->get()->first();

                    $presupuestoItem->presupuesto_id = $presupuesto->presupuesto_id;
                    $presupuestoItem->item_id = $ri->item_id;
                    $presupuestoItem->item_cantidad = $ri->item_cantidad;
                    $presupuestoItem->item_unidad_valor = (isset($precio->valor)?$precio->valor:0);

                    $presupuestoItem->registro_fecha = date('Y-m-d H:i:s');
                    $presupuestoItem->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
                    $presupuestoItem->vigencia = 1;

                    $presupuestoItem->save();
                }

            }

            $imagen = RecepcionCheckImagenModel::where('recepcion_id', '=', $recepcion_id)->get();
            foreach($imagen as $i) {
                $presupuestoImagen = new PresupuestoImagenModel();
                $presupuestoImagen->presupuesto_id = $presupuesto->presupuesto_id;
                $presupuestoImagen->archivo = $i->archivo_contenido;
                $presupuestoImagen->registro_fecha = date('Y-m-d H:i:s');
                $presupuestoImagen->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
                $presupuestoImagen->save();
            }


            return ['status'=>'success', 'presupuesto_id'=>$presupuesto->presupuesto_id];
        } else {
            return ['status'=>'error'];
        }

    }

    static function updatePresupuesto(Request $req) {

        $presupuesto_in = (object)form_parser($req->input('presupuesto'));

        if (!$presupuesto_in || !$req->input('presupuestoId')) {
            return ['status'=>'error', 'msg'=>'Invocación inconsistente.'];
        }

        \Log::debug(json_encode($presupuesto_in));

        $presupuesto_id = $req->input('presupuestoId');
        $presupuesto = PresupuestoModel::find($req->input('presupuestoId'));

        if (!$presupuesto) {
            return ['status'=>"error", 'msg'=>'Se ha producido un error al intentar guardar los cambios del presupuesto.'];
        }

        // set cambios
        $presupuesto->descripcion = (isset($presupuesto_in->descripcion) && $presupuesto_in->descripcion?$presupuesto_in->descripcion:'');
        $presupuesto->descuento_porcentual = $presupuesto_in->descuento;
        $presupuesto->observacion = ($presupuesto_in->observacion?$presupuesto_in->observacion:'');

        if ($presupuesto->save()) {

            if (isset($_SESSION["presupuesto_tmp_files"])) {

                $files = $_SESSION["presupuesto_tmp_files"];
    
                foreach($files as $f) {
                    $imagen = new PresupuestoImagenModel();
                    $imagen->presupuesto_id = $presupuesto->presupuesto_id;
                    $imagen->archivo = file_get_contents(env('HOME_APP')."/storage/tmp/".trim($f));
                    $imagen->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));;
                    $imagen->save();
                }
    
                $_SESSION["presupuesto_tmp_files"] = null;
            }

            return ['status'=>"success"];

        } else {
            return ['status'=>"error", 'msg'=>'Se ha producido un error al intentar guardar los cambios del presupuesto.'];
        }

    }

    static function getRecepcionPresupuestoRadio($recepcionId, Request $req) {

        $presupuesto =
            PresupuestoModel::
                where('recepcion_id', '=', $recepcionId)
                ->orderBy('registro_fecha', 'DESC')
                ->get();

        $html = '';
        $secuencia = count($presupuesto);
        foreach($presupuesto as $p) {
            $item =
                PresupuestoItemModel::
                    where('presupuesto_id', '=', $p->presupuesto_id)
                    ->orderBy('registro_fecha', 'DESC')
                    ->get();
            $total = 0;
            foreach($item as $i) {
                $total+= ($i->nulo_flag == 0?$i->item_unidad_valor:0);
            }
            $aprobacion =
                PresupuestoAprobacionModel::
                    where('presupuesto_id', '=', $p->presupuesto_id)
                    ->where('nulo_flag', '=', 0)
                    ->orderBy('aprobado_registro_fecha', 'DESC')
                    ->get();
            $html.='
                <tr '.(count($aprobacion)?'style="background:#aedaa0;"':'').'>
                    <td width="1%"><input type="radio" name="presupuesto_sel_id" id="presupuesto-sel-id-'.$p->presupuesto_id.'" value="'.$p->presupuesto_id.'-'.$p->secuencia.'" '.(count($aprobacion)?'checked':'').'></td>
                    <td width="5%"><label for="presupuesto-sel-id-'.$p->presupuesto_id.'"><div class="badge badge-info">#'.$p->recepcion_id.'-'.($secuencia--).'</div></label></td>
                    <td width="30%"><label for="presupuesto-sel-id-'.$p->presupuesto_id.'">'.date("d/m/Y H:i:s", strtotime($p->registro_fecha)).'</label></td>
                    <td width="30%" align="right"><label for="presupuesto-sel-id-'.$p->presupuesto_id.'"><b>$'.number_format($total, 0, ',', '.').'</b></label></td>
                    <td width="30%" align="right"><label for="presupuesto-sel-id-'.$p->presupuesto_id.'"><small>'.$p->usuario_id.'</small></label></td>
                </tr>';
        }

        return ['status'=>'success', 'html'=>$html, 'recepcion_id'=>$recepcionId];

    }

    static function setRecepcionSancion($presupuestoId, Request $req) {

        $presupuesto = PresupuestoModel::find($presupuestoId);
        if (!$presupuesto) {
            return ["status"=>"error", "msg"=>"Invocación inconsistente."];
        }

        $presupuesto_sel = PresupuestoModel::find($presupuestoId);
        $recepcion_id = $presupuesto_sel->recepcion_id;

        \Log::debug("##### Presupuesto id ".$presupuesto->presupuesto_id);
        $presupuesto_aprobacion =
            PresupuestoAprobacionModel::
                join('carmaint_manager.ge_presupuesto', 'ge_presupuesto.presupuesto_id', '=', 'ge_presupuesto_aprobacion.presupuesto_id')
                ->where('ge_presupuesto.recepcion_id', '=', $recepcion_id)
                ->get();

        foreach($presupuesto_aprobacion as $k=>$a) {
            $presupuesto_aprobacion[$k]->delete();
        }

        $aprobacion = new PresupuestoAprobacionModel();
        $aprobacion->presupuesto_id = $presupuesto->presupuesto_id;
        $aprobacion->aprobado_flag = 1;
        $aprobacion->aprobado_usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
        $aprobacion->aprobado_registro_fecha = date("Y-m-d H:i:s");;
        if ($aprobacion->save()) {
            return ["status"=>"success", "recepcion_id"=>$presupuesto->recepcion_id];
        } else {
            return ["status"=>"error", "msg"=>"Se ha producido un problema al intentar aprobar el presupuesto."];
        }

    }

    static function getPresupuestoServicioAprobado($recepcionId, Request $req) {

        \Log::debug('Recuperando items de presupuesto '.$recepcionId);

        $recepcion = RecepcionModel::find($recepcionId);
        if (!$recepcion) {
            return ['status'=>'error', 'msg'=>'Invocación inconsistente'];
        }

        $presupuesto = PresupuestoModel::where('recepcion_id', '=', $recepcion->recepcion_id)->get();
        $presupuesto_aprobado = null;
        foreach($presupuesto as $k=>$p) {
            $aprobacion = PresupuestoAprobacionModel::where('presupuesto_id', '=', $p->presupuesto_id)->get();
            if (count($aprobacion)) {
                $presupuesto_aprobado = $p;
                break;
            }
        }

        $html = '';

        if ($presupuesto_aprobado) {

            $presupuesto_item =
                PresupuestoItemModel::
                    where('presupuesto_id', '=', $presupuesto_aprobado->presupuesto_id)
                    ->where('nulo_flag', '=', 0)
                    ->get();
            $servicio = [];
            foreach($presupuesto_item as $i) {

                $item = ItemModel::find($i->item_id);
                $itemTipo = null;                

                if ($item) {
                    $itemTipo = ItemTipoModel::find($item->item_tipo_id);
                }

                $proceso_estado = 0;
                $proceso_hora = '00:00:00';

                if ($i->inicio_hora && !$i->termino_hora) {
                    $proceso_estado = 1; // en curso
                    //$proceso_hora = PresupuestoController::horas_intervalo($i->inicio_hora, date('Y-m-d H:i:s'));
                } else if ($i->termino_hora) {
                    $proceso_estado = 2; // finalizado
                    //$proceso_hora = PresupuestoController::horas_intervalo($i->inicio_hora, $i->termino_hora);
                }

                $imagen_count = PresupuestoItemImagenModel::where('presupuesto_item_id', '=', $i->presupuesto_item_id)->count();
                $observacion_count = PresupuestoItemObservacionModel::where('presupuesto_item_id', '=', $i->presupuesto_item_id)->count();

                $html.= '
                    <tr>
                        <td>#'.$i->presupuesto_item_id.'</td>
                        <td>
                            '.($item?$item->nombre:'INDETERMINADO').'<br>(#'.($item?$item->item_id:'INDETERMINADO').') 
                            <span class="badge badge-info">'.($itemTipo?$itemTipo->nombre:'').'</span>
                            </td>
                        <td>'.$i->item_cantidad.'</td>
                        <td>
                            <button type="button" class="btn btn-primary btn-sm" onclick="showPresupestoItemImagenEdit(\''.$i->presupuesto_item_id.'\');"><i class="fa fa-plus"></i> <span id="btn-image-'.$i->presupuesto_item_id.'">'.$imagen_count.'</span></button>
                            <button type="button" class="btn btn-info btn-sm" onclick="showPresupestoItemObservacionEdit(\''.$i->presupuesto_item_id.'\');"><i class="fa fa-comment"></i> <span id="btn-comment-'.$i->presupuesto_item_id.'">'.$observacion_count.'</span></button>
                        </td>
                        <td>
                            '.
                            ($proceso_estado == 0?
                                '<button type="button" class="btn btn-success" onclick="if (confirm(\'Está seguro de iniciar el procedimiento seleccionado?\')) { setProcedimientoCheck(\''.$i->presupuesto_item_id.'\', \'start\', \'presupuesto-aprobado-detalle\'); }">Iniciar <i class="fa fa-play"></i></button>':
                                ($proceso_estado == 1?
                                    '<button type="button" class="btn btn-danger" onclick="if (confirm(\'Está a punto de registrar término de actividad.\nDesea finalizar?\')) { setProcedimientoCheck(\''.$i->presupuesto_item_id.'\', \'stop\', \'presupuesto-aprobado-detalle\'); }">Finalizar <i class="fa fa-stop"></i></button>':
                                    '<button type="button" class="btn btn-default" disabled >Listo <i class="fa fa-flag-checkered"></i></button>'
                                )
                            ).'
                        </td>
                        <td><span id="presupuesto_item_progreso_'.$i->presupuesto_item_id.'"><i class="fa fa-cog fa-spin"></i></span></td>
                    </tr>';

            }

            if (!count($presupuesto_item)) {
                $html='<tr><td colspan="4">No se encontraron items vinculados al presupuesto/cotizaci&oacute;n aceptado.</td></tr>';
            }


            return ['status'=>'success', 'html'=>$html];

        }

    }

    static function setProcedimientoAccion($presupuestoItemId, Request $req) {

        \Log::debug("Presupesto item id ".$presupuestoItemId);

        if (!$req->input('action')) {
            return ['status'=>"error", 'msg'=>"Invocación inconsistente (1)."];
        }
        $action = $req->input('action');
        $item = PresupuestoItemModel::find($presupuestoItemId);

        if (!$item) {
            return ['status'=>"error", 'msg'=>"Invocación inconsistente (0)."];
        }

        if (!$item->inicio_hora && $action == 'start') {
            $item->inicio_hora = date('Y-m-d H:i:s');
        } else if ($item->inicio_hora && !$item->termino_hora && $action == 'stop') {
            $item->termino_hora = date('Y-m-d H:i:s');
        } else {
            return ['status'=>'success', 'msg'=>'Invocación inconsistente (-1).'];
        }

        $recepcion_id = PresupuestoModel::find($item->presupuesto_id)->recepcion_id;

        if ($item->save()) {
            return ['status'=>'success', 'recepcion_id'=>$recepcion_id];
        } else {
            return ['status'=>'error', 'msg'=>'Se ha producido un problema al intentar registrar la acción.'];
        }

    }

    static function getProcedimientoTiempo($recepcionId, Request $req) {

        \Log::debug('Recuperando tiempo '.$recepcionId);

        $presupuesto =
            PresupuestoModel::
                where('recepcion_id', '=', $recepcionId)
                ->orderBy('registro_fecha', 'DESC')
                ->get();
        if (!count($presupuesto)) {
            return ['status'=>'success', 'msg'=>'Invocación inconsistente.'];
        }

        $aprobacion = null;
        $presupuesto_ids = [];

        foreach($presupuesto as $p) {

            $aprobacion =
                PresupuestoAprobacionModel::
                    where('presupuesto_id', '=', $p->presupuesto_id)
                    ->orderBy('aprobado_registro_fecha', 'DESC')
                    ->get();

            if (count($aprobacion)) {
                $presupuesto_ids[] = $p->presupuesto_id;
            }
        }

        $detail = [];

        foreach($presupuesto_ids as $presupuesto_id) {
            \Log::debug('Presupuesto aprobado '.$presupuesto_id);
            $item =
                PresupuestoItemModel::
                    where('presupuesto_id', '=', $presupuesto_id)
                    ->where('nulo_flag', '=', 0)
                    ->get();
            
            foreach ($item as $i) {

                \Log::debug('Item '.$i->presupuesto_item_id);

                $horaInicio = new \DateTime($i->inicio_hora);
                if ($i->termino_hora) {
                    $horaTermino = new \DateTime($i->termino_hora);
                } else {
                    $horaTermino = new \DateTime(date('Y-m-d H:i:s'));
                }
                $interval = $horaInicio->diff($horaTermino);
                $tiempo = $interval->format('%H:%i:%s');

                $detail[$presupuesto_id][$i->presupuesto_item_id][] = $tiempo;
            }

        }

        $horas = [];

        foreach($detail as $presupuesto=>$p) {
            foreach($p as $item=>$i) {
                foreach($i as $hora) {

                    $horas[$presupuesto][$item] =
                        PresupuestoController::horas_sumar(
                            (isset($horas[$presupuesto][$item])?$horas[$presupuesto][$item]:'00:00:00'),
                            $hora);
                }
            }
        }

        return ['status'=>'success', 'detail'=>$horas];

    }

    static function horas_sumar($hora1, $hora2) {

        list($h, $m, $s) = explode(':', $hora2); //Separo los elementos de la segunda hora
        $a = new \DateTime($hora1); //Creo un DateTime
        $b = new \DateInterval(sprintf('PT%sH%sM%sS', $h, $m, $s)); //Creo un DateInterval
        $a->add($b); //SUMO las horas

        return $a->format('H:i:s'); //Retorno la Suma

    }

    static function horas_intervalo($hora1, $hora2) {

        $date1 = new \DateTime($hora1);
        $date2 = new \DateTime($hora2);
        $diff = $date1->diff($date2);
        // will output 2 days
        return $diff->days.'Y '.$diff->days.'M '.$diff->days.'D '.$diff->h.':'.$diff->m.':'.$diff->s;

    }

    static function getItemObservacionList($presupuestoItemId, Request $req) {

        $_SESSION['presupuesto_item_id_sel'] = $presupuestoItemId;

        $observacion = PresupuestoItemObservacionModel::where('presupuesto_item_id', '=', $presupuestoItemId)->get();

        $html = '';
        foreach($observacion as $o) {
            $html.='
                <tr>
                    <td width="3%">'.$o->presupuesto_item_observacion_id.'</td>
                    <td>'.$o->observacion.'</td>
                    <td width="1%">
                        <button type="button" class="btn btn-sm btn-info" onclick="if (confirm(\'¿Está seuro de eliminar la observación actual?\')) { unsetPresupuestoItemObservacion(\''.$presupuestoItemId.'\', \''.$o->presupuesto_item_observacion_id.'\'); }"><i class="fa fa-trash"></i></button>
                    </td>
                </tr>';
        }

        return ['status'=>'success', 'html'=>$html, 'count'=>count($observacion)];
    }

    static function getItemImagenList($presupuestoItemId, Request $req) {

        $_SESSION['presupuesto_item_id_sel'] = $presupuestoItemId;

        $imagen = PresupuestoItemImagenModel::where('presupuesto_item_id', '=', $presupuestoItemId)->get();

        $html = '';
        $seq = 0;
        foreach($imagen as $i) {
            $dir = env('HOME_APP').'public/tmp';
            $file_name = 'presupuesto_item_imagen_'.date('YmdHis').'_'.$i->presupuesto_item_id.'_'.$seq++;
            $file = file_put_contents($dir.'/'.$file_name, $i->contenido);
            $html.='
                <tr>
                    <td width="3%">'.$i->presupuesto_item_imagen_id.'</td>
                    <td>
                        <img src="'.asset('tmp/'.$file_name).'" class="img-responsive">
                    </td>
                    <td width="1%">
                        <button type="button" class="btn btn-sm btn-info" onclick="if (confirm(\'¿Está seguro de eliminar la imagen?\')) { unsetPresupuestoItemImg(\''.$presupuestoItemId.'\', \''.$i->presupuesto_item_imagen_id.'\'); }"><i class="fa fa-trash"></i></button>
                    </td>
                </tr>';
        }

        if (!count($imagen)) {
            $html='<tr><td colspan="2">No hay im&aacute;genes.</td></tr>';
        }
        return ['status'=>'success', 'html'=>$html, 'count'=>count($imagen)];
    }

    static function setItemObservacion(Request $req) {

        if (!isset($_SESSION['presupuesto_item_id_sel']) || !$_SESSION['presupuesto_item_id_sel']) {
            return ['status'=>'error', 'msg'=>'Invocación inconsistente.'];
        }

        $presupuesto_item_id = $_SESSION['presupuesto_item_id_sel'];

        $observacion = $req->input('observacion');
        $itemObservacion = new PresupuestoItemObservacionModel();
        $itemObservacion->presupuesto_item_id = $_SESSION['presupuesto_item_id_sel'];
        $itemObservacion->observacion = $observacion;
        $itemObservacion->registro_fecha = date('Y-m-d H:i:s');
        $itemObservacion->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
        if ($itemObservacion->save()) {
            return ['status'=>'success', 'presupuesto_item_id'=>$presupuesto_item_id];
        }
        return ['status'=>'error', 'msg'=>'Error al intentar guardar la observación.'];

    }

    static function unsetItemObservacion($presupuestoItemObservacionId, Request $req) {

        $observacion = PresupuestoItemObservacionModel::find($presupuestoItemObservacionId);
        
        if ($observacion) {
            if ($observacion->delete()) {
                return ['status'=>'success'];
            }
        }
        
        return ['status'=>'error', 'msg'=>'Se ha producido un problema al intentar eliminar la observacion.'];

    }

    static function unsetItemImagen($presupuestoItemImagenId, Request $req) {

        $imagen = PresupuestoItemImagenModel::find($presupuestoItemImagenId);
        
        if ($imagen) {
            if ($imagen->delete()) {
                return ['status'=>'success'];
            }
        }
        
        return ['status'=>'error', 'msg'=>'Se ha producido un problema al intentar eliminar la imagen.'];

    }

    static function setItemPrice($presupuestoItemId, Request $req) {

        $item = PresupuestoItemModel::find($presupuestoItemId);

        if (!$item) {
            return ['status'=>'error', 'msg'=>'Se ha producido un error al intentar actualizar el precio del item.'];
        }

        $item->item_unidad_valor = $req->input('price');
        if ($item->save()) {

            $precio = PrecioListaItemModel::where('item_id', '=', $item->item_id)->get();

            \Log::debug($precio);

            if (count($precio)) {
                \Log::debug("Actualizando precio lista");
                foreach($precio as $k=>$p) {
                    $precio[$k]->valor = $req->input('price');
                    $precio[$k]->save();
                }
            } else {
                \Log::debug("Creando precio lista");
                $precio = new PrecioListaItemModel();
                $precio->precio_lista_id = 1;
                $precio->item_id = $item->item_id;
                $precio->valor = $req->input('price');
                $precio->registro_fecha = date('Y-m-d H:i:s');
                $precio->usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
                $precio->vigencia = 1;
                $precio->save();
            }

            return ['status'=>'success', 'presupuesto_item_id'=>$item->presupuesto_item_id, 'price'=>$item->item_unidad_valor];

        }

    }

    static function getItemPrice($presupuestpItemId, Request $req) {

        $item = PresupuestoItemModel::find($presupuestpItemId);

        if (!$item) {
            return ['status'=>'error', 'msg'=>'Invocación inconsistente.'];
        }

        \Log::debug($item);

        return ['status'=>'success', 'recepcion_item_id'=>$item->presupuesto_item_id, 'price'=>$item->item_unidad_valor];

    }

}
