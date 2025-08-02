<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

use App\Models\RecepcionServicioModel;


class RecepcionServicioController extends Controller
{

    static function setServicioObservacion($recepcionServicioId, Request $req) {

        $recepcionServicio = RecepcionServicioModel::find($recepcionServicioId);
        if (!$recepcionServicio) {
            return ['status'=>'error', 'msg'=>'Invocación inconsistente'];
        }

        $recepcionServicio->observacion = $req->input('observacion');

        if ($recepcionServicio->save()) {
            return ['status'=>'success'];
        } else {
            return ['status'=>'error', 'msg'=>'Se ha producido un problema al intentar almacenar la observacion.'];
        }
    }

    static function getServicioObservacion($recepcionServicioId, Request $req) {

        $recepcionServicioId = RecepcionServicioModel::find($recepcionServicioId);
        return ['status'=>'success', 'observacion'=>$recepcionServicioId->observacion, 'recepcion_servicio_id'=>$recepcionServicioId->recepcion_servicio_id];

    }

}
