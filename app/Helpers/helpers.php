<?php

use App\Models\Usuario;
use App\Models\UsuarioPerfil;
use App\Models\Perfil;
use App\Models\PerfilAcceso;
use App\Models\Acceso;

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
    $d3 = strrev(base64_decode($d1[1]));
    $d4 = explode("&&", $d3);
    return base64_decode($d4[0]);
}

function form_parser($form) {
    $obj = new stdClass();
    foreach($form as $f) {
        $obj->{$f["name"]}=$f["value"];
    }
    return $obj;
}

function get_accesos($usuario_id) {
    $usuarioPerfil = UsuarioPerfil::where("usuario_id", "=", $usuario_id)->first();
    $perfilAcceso = PerfilAcceso::where("perfil_id", "=", $usuarioPerfil->perfil_id)->get();
    $accesos = [];
    foreach($perfilAcceso as $pa) {
        $acceso = Acceso::where("acceso_id", "=", $pa->acceso_id)->get();
        foreach($acceso as $a) {
            $accesos[$a->etiqueta] = 1;
        }
    }
    return $accesos;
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