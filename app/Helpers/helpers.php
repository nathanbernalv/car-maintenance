<?php

use App\Models\UsuarioModel;
use App\Models\UsuarioPerfilModel;
use App\Models\PerfilModel;
use App\Models\PerfilAccionModel;
use App\Models\AccesoModel;
use App\Models\AccesoAccionModel;
use App\Models\PresupuestoModel;
use App\Models\PresupuestoItemModel;
use App\Models\ItemModel;
use App\Models\ItemTipoModel;

function encode($str, $key) {
    return 
        base64_encode(
            strrev($key."&&".base64_encode(
                strrev(
                    base64_encode($str)."&&".$key)
                )
            )
        );
}

function decode($str, $key) {
    $d1 = explode("&&", strrev(base64_decode($str)));
    \Log::debug(count($d1));
    if (count($d1)<2) {
        return null;
    }
    $d3 = strrev(base64_decode($d1[1]));
    $d4 = explode("&&", $d3);
    return base64_decode($d4[0]);
}

function form_parser($form) {

    $obj = new stdClass();
    $c = 0;

    foreach($form as $f) {

        if (strpos($f["name"], "[]")) {

            $s = substr($f["name"], 0 ,strpos($f["name"], "[]"));
            if (!isset($obj->{$s})) {
                $attr = [];
                foreach($form as $k=>$fin) {
                    if ($fin["name"] == $s."[]") {
                        $attr[] = $fin["value"];
                    }
                }
                $obj->{$s} = $attr;
            }

        } else {

            $obj->{$f["name"]} = $f["value"];
        }

    }
    return $obj;
}



function get_accesos($usuario_id) {

    $usuarioPerfil = UsuarioPerfilModel::where("usuario_id", "=", $usuario_id)->first();
    if (!$usuarioPerfil) {
        return [];
    }
    $perfilAcceso = PerfilAccionModel::where("perfil_id", "=", $usuarioPerfil->perfil_id)->get();
    $accesos = [];

    foreach($perfilAcceso as $pa) {
        $acceso = AccesoAccionModel::where("acceso_accion_id", "=", $pa->acceso_accion_id)->get();
        foreach($acceso as $a) {
            $accesos[$a->descriptor] = 1;
        }
    }
    return $accesos;
}

function get_perfil($usuario_id) {

    $usuarioPerfil = 
        UsuarioPerfilModel::
            where("usuario_id", "=", $usuario_id)
            ->join('carmaint_authorization.au_perfil', 'au_usuario_perfil.perfil_id', 'au_perfil.perfil_id')
            ->get();

    if (!count($usuarioPerfil)) {
        return [];
    }

    $perfil = [];

    foreach($usuarioPerfil as $p) {
        $perfil[$p->nombre] = 1;
    }

    return $perfil;
}

function getMesNombre($mes) {
    $m = $mes*1;
    $meses=
        [
            1=>"Enero",
            2=>"Febrero",
            3=>"Marzo",
            4=>"Abril",
            5=>"Mayo",
            6=>"Junio",
            7=>"Julio",
            8=>"Agosto",
            9=>"Septiembre",
            10=>"Octubre",
            11=>"Noviembre",
            12=>"Diciembre",
        ];
    return $meses[$m];
}

function getHH($presupuesto_id) {

    $presupuesto = PresupuestoModel::find($presupuesto_id);
    $inicio_hora = null;
    $termino_hora = null;

    $items = [];

    if ($presupuesto) {

        $item = PresupuestoItemModel::where('presupuesto_id', '=', $presupuesto->presupuesto_id)->get();
        $interval = DateInterval::createFromDateString('0 day');
        
        foreach($item as $i) {

            $it = ItemModel::find($i->item_id);
            $it->item_tipo = ItemTipoModel::find($it->item_tipo_id);
            $inicio_hora = new DateTime($i->inicio_hora);
            $termino_flag = false;
            if ($i->termino_hora) {
                $termino_hora = new DateTime($i->termino_hora);
                $termino_flag = true;
            } else {
                $termino_hora = new DateTime(date('Y-m-d H:i:s'));
            }
            
            $interval = $inicio_hora->diff($termino_hora);
            $items[$i->presupuesto_item_id] =
                [
                    'presupuesto_item'=>$i,
                    'item'=>$it,
                    'interval'=>
                        [
                            'anios'=>$interval->format('%Y'),
                            'meses'=>$interval->format('%M'),
                            'dias'=>$interval->format('%D'),
                            'horas'=>$interval->format('%H'),
                            'minutos'=>$interval->format('%I'),
                            'segundos'=>$interval->format('%s'),
                        ],
                    'termino_flag'=>$termino_flag,
                ];
        }

        return $items;

    } else {

        return false;

    }

    return $interval;

}