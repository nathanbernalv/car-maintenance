<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\FaenaModel;
use App\Models\ComunaModel;
use App\Models\MandanteModel;
use App\Models\UsuarioModel;
use App\Models\PersonaModel;
use App\Models\TurnoProduccionModel;

class FormController extends Controller
{
    
    static function getFaenaForm() {

        $faena = FaenaModel::all();
        foreach($faena as $k=>$f) {
            $mandante = MandanteModel::find($f->mandante_id);
            $faena[$k]->mandante = $mandante;
        }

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
                ->join('agroharvest_manager.ge_faena_turno', 'ge_faena_turno.faena_id', 'ge_faena.faena_id')
                ->join('agroharvest_manager.ge_mandante', 'ge_mandante.mandante_id', 'ge_faena.mandante_id')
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
            \Log::debug("region ".$req->input('region_id'));
            $data = ComunaModel::where('region_id', '=', $req->input('region_id'))->get();
            foreach($data as $d) {
                $html.='
                    <option value="'.$d->comuna_id.'">'.$d->nombre.'</option>';
            }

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

}
