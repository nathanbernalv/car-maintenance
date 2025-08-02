<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\MovilModel;
use App\Models\FabricanteModel;
use App\Models\FabricanteModeloModel;
use App\Models\CombustibleTipoModel;
use App\Models\FaenaModel;
use App\Models\RecepcionTipoModel;
use App\Models\RecepcionModel;
use App\Models\RecepcionEstadoModel;
use App\Models\RecepcionImagenModel;
use App\Models\RecepcionServicioModel;
use App\Models\FaenaParametroModel;
use App\Models\ComunaModel;
use App\Models\MandanteModel;
use App\Models\UsuarioModel;
use App\Models\PersonaModel;
use App\Models\PersonaContactoModel;
use App\Models\TemporeroModel;
use App\Models\FaenaTurnoModel;
use App\Models\FaenaGastoTipoModel;
use App\Models\TurnoProduccionModel;
use App\Models\PresupuestoModel;
use App\Models\PresupuestoItemModel;
use App\Models\ServicioModel;
use App\Models\ItemModel;
use App\Models\ItemTipoModel;
use App\Models\RecepcionChecklistCategoriaModel;
use App\Models\RecepcionChecklistAmbitoModel;
use App\Models\RecepcionChecklistItemModel;
use App\Models\RecepcionChecklistModel;

use Illuminate\Support\Facades\DB;

class FormController extends Controller
{
 
    public $accesos = [];

    public function _construct() {
        $usuario_id = decode($_SESSION["user_session"], env('AGRO_KEY'));
        $accesos = get_accesos($usuario_id);
    }

    static function getFaenaForm() {

        $faena = FaenaModel::all();
        foreach($faena as $k=>$f) {
            $mandante = MandanteModel::find($f->mandante_id);
            $faena[$k]->mandante = $mandante;
        }

        $gastoTipo = FaenaGastoTipoModel::where('vigencia', '=', 1)->get();
        $mandante = MandanteModel::all();
        return ["faena"=>$faena, "mandante"=>$mandante];

    }

    static function getTemporeroForm() {

        $faena = FaenaModel::where('vigencia', '=', 1)
            ->whereOr('inicio_fecha', '<=', now())
            ->whereOr('termino_fecha', '>=', now())
            ->get();
        foreach($faena as $k=>$f) {
            $mandante = MandanteModel::find($f->mandante_id);
            $faena[$k]->mandante = $mandante;
        }

        \Log::debug($faena);

        return ["faena"=>$faena];

    }

    static function getProduccionForm() {

        $produccion = TurnoProduccionModel::all();

        $faena =
            FaenaModel::
                selectRaw('
                    ge_faena_turno.faena_id         faena_id,
                    ge_faena_turno.faena_turno_id   turno_id,
                    ge_faena.nombre                 faena_nombre,
                    ge_mandante.nombre               mandante_nombre')
                ->join('carmaint_manager.ge_faena_turno', 'ge_faena_turno.faena_id', 'ge_faena.faena_id')
                ->join('carmaint_manager.ge_mandante', 'ge_mandante.mandante_id', 'ge_faena.mandante_id')
                ->where('ge_faena.vigencia', '=', 1)
                ->whereOr('ge_faena.inicio_fecha', '<=', now())
                ->whereOr('ge_faena.termino_fecha', '>=', now())
                ->whereNull('ge_faena_turno.cierre_fecha')
                ->get();

        \Log::debug($faena);

        return ["produccion"=>$produccion, "faena"=>$faena];

    }

    static function getMandanteForm() {

        $mandante = MandanteModel::all();
        foreach($mandante  as $k=>$m) {
            $comuna = ComunaModel::find($m->comuna_id);
            $mandante[$k]->comuna = $comuna;

            $usuario = UsuarioModel::find($m->usuario_id);
            $usuario->persona = PersonaModel::find($usuario->persona_id);
            $mandante[$k]->usuario = $usuario;

        }
        return ["mandante"=>$mandante];

    }

    static function getOptions($entity, Request $req) {

        $html = '';

        if ($entity == 'comuna') {

            $data = ComunaModel::where('region_id', '=', $req->input('id'))->get();
            foreach($data as $d) {
                $html.='
                    <option value="'.$d->comuna_id.'">'.$d->nombre.'</option>';
            }

        } else if ($entity == 'modelo') {

            $data = FabricanteModeloModel::where('fabricante_id', '=', $req->input('id'))->get();
            foreach($data as $d) {
                $html.='
                    <option value="'.$d->fabricante_modelo_id.'">'.$d->modelo.'</option>';
            }

        }

        if (!count($data)) {
            $html='<option>No se encontraron dependencias</option>';
        }

        return [ 'status'=>'success', 'options'=>$html, 'count'=>count($data) ];

    }

    static function getAsistenciaForm() {

        $produccion = TurnoProduccionModel::all();
        $faena = FaenaModel::where('vigencia', '=', 1)
            ->where('inicio_fecha', '<=', now())
            ->where('termino_fecha', '>=', now())
            ->get();

        foreach($faena as $k=>$f) {
            $mandante = MandanteModel::find($f->mandante_id);
            $faena[$k]->mandante = $mandante;
        }

        \Log::debug($faena);

        return ["produccion"=>$produccion, "faena"=>$faena];

    }

    static function getUsuarioForm() {

        $faena = FaenaModel::where("vigencia", "=", 1)->get();
        $usuario = UsuarioModel::all();
        return ["usuario"=>$usuario, "faena"=>$faena];

    }

    static function getWorkRecepcionForm($recepcion_id) {

        $recepcion = RecepcionModel::find($recepcion_id);
        $recepcion->movil = MovilModel::find($recepcion->movil_id);
        $recepcion->modelo = (isset($recepcion->movil->fabricante_modelo_id)?FabricanteModeloModel::find($recepcion->movil->fabricante_modelo_id):new FabricanteModeloModel());
        $recepcion->fabricante = (isset($recepcion->modelo->fabricante_id)?FabricanteModel::find($recepcion->modelo->fabricante_id):new FabricanteModel());
        $recepcion->responsable = PersonaModel::find($recepcion->responsable_persona_id);
        $recepcion->responsable->contacto = PersonaContactoModel::where('persona_id', '=', $recepcion->responsable_persona_id)->orderBy('fecha_registro', 'DESC')->get()->first();
        \Log::debug("Mandante ".$recepcion->mandante_persona_id);
        $recepcion->mandante = PersonaModel::find($recepcion->mandante_persona_id);
        if ($recepcion->mandante) {
            $recepcion->mandante->contacto = PersonaContactoModel::where('persona_id', '=', $recepcion->mandante_persona_id)->orderBy('fecha_registro', 'DESC')->get()->first();
        }
        $recepcion->faena = FaenaModel::find($recepcion->faena_id);
        $recepcion->usuario = UsuarioModel::find($recepcion->usuario_id);
        $recepcion->usuario->persona = PersonaModel::find($recepcion->usuario->persona_id);
        $usuario = UsuarioModel::find(decode($_SESSION["user_session"], env('AGRO_KEY')));
        $usuario->persona = PersonaModel::find($usuario->persona_id);

        $presupuesto = PresupuestoModel::where('recepcion_id', '=', $recepcion_id)->get();
        foreach($presupuesto as $k=>$p) {
            $presupuesto[$k]->usuario = UsuarioModel::find($p->usuario_id);
            $presupuesto[$k]->usuario->persona = PersonaModel::find($presupuesto[$k]->usuario->persona_id);
        }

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
                    "observacion"=>$c->observacion,
                ]; 
        }

        $imagen = RecepcionImagenModel::where('recepcion_id', '=', $recepcion->recepcion_id)->get();
        $index = 0;
        $archivo = [];
        \Log::debug($imagen);
        foreach($imagen as $i) {
            $file_name = date('YmdHis').'-'.$index++;
            file_put_contents(env('HOME_APP').'/public/tmp/'.$file_name, $i->archivo_contenido);
            $archivo[] = 
                [
                    "archivo"=>$file_name,
                    "observacion"=>$i->observacion
                ];

        }

        $recepcion->servicio =
            RecepcionServicioModel::
                where('recepcion_id', '=', $recepcion_id)
                ->where('vigencia', '=', 1)
                ->get();
        foreach($recepcion->servicio as $k=>$s) {
            $recepcion->servicio[$k]->servicio = ServicioModel::find($s->servicio_id);
        }
        return ["recepcion"=>$recepcion, "usuario"=>$usuario, 'presupuesto'=>$presupuesto, 'categoria'=>$categoria, "checklist"=>$checklist , "imagen"=>$archivo];

    }

    static function getWorkForm(Request $req) {

        $usuario = AuthenticationController::sessionUser();

        if (!$usuario) {
            return ["status"=>"closed"];
        }

        $cierre = $req->input("cierre");
        $recepcion = new RecepcionModel();
/*            leftJoin('carmaint_manager.ge_presupuesto', 'ga_recepcion.recepcion_id', 'ge_presupuesto.recepcion_id')
            ->leftJoin('carmaint_manager.ge_presupuesto_aprobacion', 'ge_presupuesto_aprobacion.presupuesto_id', 'ge_presupuesto.presupuesto_id');*/

        if (array_search("Mecánico", $usuario->perfil) && count($usuario->perfil)) {
            \Log::debug(__METHOD__."Mecanido!!!!");
        }

        if (array_search("Mecánico", array_keys($usuario->perfil)) !== false) {

            $recepcion =
                $recepcion
                    ->join('carmaint_garage.ga_recepcion_usuario', 'ga_recepcion.recepcion_id', '=', 'ga_recepcion_usuario.recepcion_id')
                    ->where('ga_recepcion_usuario.ejecucion_usuario_id', '=', $usuario->usuario_id);

        }

        if (!$cierre) {
            $recepcion =$recepcion->where('recepcion_cierre_tipo_id', '=', null)->get();
        } else if ($cierre == 1) {
            $recepcion = $recepcion->where('recepcion_cierre_tipo_id', '<>', null)->get();
        } else if ($cierre == 2) {
            $recepcion = $recepcion->all();
        } else if ($cierre == 3) {
            $recepcion = $recepcion
                ->leftJoin('carmaint_garage.ga_recepcion_checklist', 'ga_recepcion.recepcion_id', 'ga_recepcion_checklist.recepcion_id')
                ->where('ga_recepcion_checklist.observacion', '<>', null)
                ->get();
        }

        \Log::debug("Recepciones ".count($recepcion));

        $recepcion_top = [];
        $recepcion_rest = [];

        foreach($recepcion as $k=>$r) {

            \Log::debug("Recepción ".$r->recepcion_id); 
            $hora = null;

            $sql = "
                SELECT
                    *
                FROM
                    carmaint_manager.ge_presupuesto p
                INNER JOIN
                    carmaint_manager.ge_presupuesto_item i
                    ON
                        p.presupuesto_id=i.presupuesto_id AND
                        i.inicio_hora IS NOT NULL AND
                        i.termino_hora IS NULL
                WHERE
                    p.recepcion_id='".$r->recepcion_id."'";

            $aprobaciones = DB::select($sql);

            if (count($aprobaciones)) {
                $recepcion_top[] = $r;
                $recepcion_top[count($recepcion_top)-1]->ejecucion_flag = 1;
            } else {
                $recepcion_rest[] = $r;
                $recepcion_rest[count($recepcion_rest)-1]->ejecucion_flag = 0;
            }

        }

/*        \Log::debug("TOP ".count($recepcion_top));
        \Log::debug("REST ".count($recepcion_rest));

        if (count($recepcion_top)) {
            $recepcion_top = \App\Http\Controllers\FormController::setRecepcionPropiedadesWork($recepcion_top);
        }
        if (count($recepcion_rest)) {
            $recepcion_rest = FormController::setRecepcionPropiedadesWork($recepcion_rest);
        }*/

        $recepcion_top = FormController::setRecepcionPropiedadesWork($recepcion_top);
        $recepcion_rest = FormController::setRecepcionPropiedadesWork($recepcion_rest);

        $estado = RecepcionEstadoModel::all();

        return ["recepcion_top"=>$recepcion_top, "recepcion"=>$recepcion_rest, "estado"=>$estado, "cierre"=>$cierre];

    }

    static function setRecepcionPropiedadesWork($recepcion_list) {

        foreach($recepcion_list as $k=>$r) {

            $movil = MovilModel::find($r->movil_id);
            $combustible_tipo = ($movil->combustible_tipo_id?CombustibleTipoModel::find($movil->combustible_tipo_id):new CombustibleTipoModel());
            $modelo = ($movil->fabricante_modelo_id?FabricanteModeloModel::find($movil->fabricante_modelo_id):new FabricanteModeloModel());
            $fabricante = ($modelo->fabricante_id?FabricanteModel::find($modelo->fabricante_id):new FabricanteModel());
            $recepcion_list[$k]->responsable = ($r->responsable_persona_id?PersonaModel::find($r->responsable_persona_id):new PersonaModel());
            $recepcion_list[$k]->mandante = ($r->mandante_persona_id?PersonaModel::find($r->mandante_persona_id):new PersonaModel());

            $recepcion_list[$k]->usuario = UsuarioModel::find($r->usuario_id);
            $recepcion_list[$k]->usuario->persona = PersonaModel::find($recepcion_list[$k]->usuario->persona_id);
            $ejecucion =
                PresupuestoModel::
                    join('carmaint_manager.ge_presupuesto_item', 'ge_presupuesto_item.presupuesto_id', 'ge_presupuesto.presupuesto_id')
                    ->where('ge_presupuesto.recepcion_id', '=', $r->recepcion_id)
                    ->where('ge_presupuesto_item.inicio_hora', 'IS NOT', null)
                    ->where('ge_presupuesto_item.termino_hora', 'IS', null)
                    ->get();

            \Log::debug('Recepción '.$r->recepcion_id.' Count '.count($ejecucion));
            $recepcion_list[$k]->ejecucion_flag = count($ejecucion); 
            
            $movil->combustible_tipo = $combustible_tipo;
            $movil->fabricante = $fabricante;
            $movil->modelo = $modelo;
            $recepcion_list[$k]->movil = $movil;
        }

        return $recepcion_list;

    }

    static function getRecepcionForm(Request $req) {

        \Log::debug("FORMULARIO PARA ".$req->input('recepcion_id'));
        \Log::debug("Recepcion session ".isset($_SESSION["recepcion_edit_id"])." : ".(isset($_SESSION["recepcion_edit_id"])?$_SESSION["recepcion_edit_id"]:NULL));

        $tipo = RecepcionTipoModel::orderBy('recepcion_tipo_id', 'ASC')->get();
        $fabricante = FabricanteModel::orderBy('nombre')->get();
        $combustible = CombustibleTipoModel::all();
        return ["fabricante"=>$fabricante, "combustible"=>$combustible, "recepcion_tipo"=>$tipo];

    }

    static function getDashboard() {

        $sql="
            SELECT
                t.faena_id faena_id,
                t.faena_turno_id faena_turno_id,
                DATE_FORMAT(t.registro_fecha, '%d/%m/%Y') fecha
            FROM
                carmaint_manager.ge_faena_turno t
            GROUP BY
                t.faena_turno_id, 
                DATE_FORMAT(t.registro_fecha, '%d/%m/%Y')";
      
        $faenaTurno = DB::select($sql);
        $produccionItems = [];

        foreach($faenaTurno as $k=>$ft) {

            //$faenaTurno[$k] = $ft;
            $temporero = TemporeroModel::where("faena_turno_id", "=", $ft->faena_turno_id)->get();
            $persona = [];

            foreach($temporero as $t) {
                $persona[$t->persona_id] = $t;
            }

            $faenaTurno[$k]->persona = $persona;
            $faena = FaenaModel::find($ft->faena_id);
            $faenaParametro = FaenaParametroModel::where("faena_id", "=", $faena->faena_id)->get()->first();
            $faena->produccion = $faenaParametro->recoleccion_unitaria_medida." $".number_format($faenaParametro->recoleccion_valor_medida, 0, ',', '.');
            $faenaTurno[$k]->faena = $faena;

            $produccion = 
                TurnoProduccionModel::
                    where("faena_turno_id", "=", $ft->faena_turno_id)
                    ->where("nulo_estado", "=", 0)
                    ->get();
            $unitaria_cantidad = 0;
            $unitaria_kilos = 0;
            $unitaria_medida = 'Tarros';
            $recoleccion_produccion = 0;
            foreach($produccion as $p) {
                $unitaria_cantidad+= $p->produccion_unitaria;
                $unitaria_kilos+= $p->produccion_kilo;
                $recoleccion_produccion+= $p->produccion_unitaria * $faenaParametro->recoleccion_valor_medida;
            }
            $faenaTurno[$k]->produccion_unitaria = $unitaria_cantidad." ".$faenaParametro->recoleccion_unitaria_medida;
            $faenaTurno[$k]->produccion_kilos = $unitaria_kilos;
            $faenaTurno[$k]->recoleccion_produccion = $recoleccion_produccion;

        }

        return [ "produccion" => $faenaTurno ];

    }

    static function getAdminForm(Request $req) {

        \Log::debug($req->input("tipo"));
        $tipo = $req->input("tipo");
        $item = ItemModel::
                    selectRaw("
                        ge_item.item_id item_id,
                        ge_item.nombre nombre,
                        ge_item.descripcion descripcion,
                        ge_item.registro_fecha registro_fecha,
                        ge_item.usuario_id usuario_id,
                        ge_item_tipo.nombre tipo_nombre,
                        CONCAT(pe_persona.nombres, ' ', pe_persona.paterno, ' ', pe_persona.materno) usuario_nombre")
                    ->orderBy('nombre')
                    ->join('carmaint_manager.ge_item_tipo', 'ge_item.item_tipo_id', 'ge_item_tipo.item_tipo_id')
                    ->join('carmaint_authorization.au_usuario', 'ge_item.usuario_id', 'au_usuario.usuario_id')
                    ->join('carmaint_person.pe_persona', 'au_usuario.persona_id', 'pe_persona.persona_id');
        if ($tipo == 'p') {
            $item = $item->where('ge_item.item_tipo_id', '=', 2);
        } elseif ($tipo == 's') {
            $item = $item->where('ge_item.item_tipo_id', '=', 1);
        }
        $item = $item->get();

        \Log::debug($item);

        return ["item"=>$item];

    }

    static function getItemForm() {

        $servicio = ServicioModel::all();
        $tipo = ItemTipoModel::all();
        return ["tipo"=>$tipo, "servicio"=>$servicio];

    }

    static function getRecepcionChecklist() {

        \Log::debug("NUEVA Recepcion session ".isset($_SESSION["recepcion_edit_id"])." ".(isset($_SESSION["recepcion_edit_id"])?$_SESSION["recepcion_edit_id"]:NULL));

        $tipo = RecepcionTipoModel::orderBy('recepcion_tipo_id', 'ASC')->get();
        \Log::debug($tipo); 
        $fabricante = FabricanteModel::orderBy('nombre')->get();
        $combustible = CombustibleTipoModel::all();
        $servicio = ServicioModel::all();

        $checklist = RecepcionChecklistCategoriaModel::all();
        foreach($checklist as $k=>$c) {
            $checklist[$k]->getItem(); 
        }
        
        return ["fabricante"=>$fabricante, "combustible"=>$combustible, "servicio"=>$servicio, "checklist"=>$checklist, "recepcion_tipo"=>$tipo];

    }

    static function getItemEditForm() {

        $servicio = ServicioModel::all();
        return ["servicio"=>$servicio];

    }

    static function getPresupuestoEditForm($presupuesto_id, Request $req) {

        if (!AuthenticationController::sessionUser()) {
            return ["status"=>"closed"];
        }

        $_SESSION["presupuesto_edit_id"] = $presupuesto_id;
        $presupuesto = PresupuestoModel::find($presupuesto_id);
        return ['presupuesto'=>$presupuesto];
    
    }

}
