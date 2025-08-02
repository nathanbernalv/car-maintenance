<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\ServicioModel;

class ServicioController extends Controller
{
    
    static function search(Request $req) {

        \Log::debug($req->input('txt'));

        $servicio =
            ServicioModel::
                whereRaw("UPPER(TRIM(nombre)) LIKE '%".trim(strtoupper($req->input('txt')))."%'")
                ->orderBy('nombre', 'ASC')
                ->get();

        \Log::debug(count($servicio));

        $html = '';
        
        $recepcion_id = isset($_SESSION["recepcion_set_id"])?$_SESSION["recepcion_set_id"]:null;

        foreach ($servicio as $s) {

            $html.='
                <tr>
                    <td>'.$s->servicio_id.'</td>
                    <td>'.$s->nombre.'</td>
                    <td>
                        <button type="button" class="btn btn-primary" onclick="addRecepcionServicio(\''.$recepcion_id.'\', \''.$s->servicio_id.'\');">
                            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="M713-600 600-713l56-57 57 57 141-142 57 57-198 198ZM200-120v-640q0-33 23.5-56.5T280-840h240v80H280v518l200-86 200 86v-278h80v400L480-240 200-120Zm80-640h240-240Z"/></svg>
                        </button>
                    </td>
                </tr>';

        }

        return ['status'=>'success', 'html'=>$html];

    }

}

