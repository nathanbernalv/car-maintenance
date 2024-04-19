<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\UsuarioModel;
use App\Models\PersonaModel;
use Illuminate\View\View;

class MenuController extends Controller
{
    
    static function sendForm($module) {

        \Log::debug(AuthenticationController::sessionUser());
        if (!AuthenticationController::sessionUser()) {
            \Log::debug('Redirect');
            return redirect('/login');
        }
    
        $usuario = UsuarioModel::find(decode($_SESSION["user_session"], env('AGRO_KEY')));
        $persona = PersonaModel::find($usuario->persona_id);

        $form = null;
        if ($module == 'faena') {
            $form = FormController::getFaenaForm();
        } else if ($module == 'mandante') {
            $form = FormController::getMandanteForm();
        } else if ($module == 'temporero') {
            $form = FormController::getTemporeroForm();
        } else if ($module == 'produccion') {
            $form = FormController::getProduccionForm();
        } else if ($module == 'asistencia') {
            $form = FormController::getAsistenciaForm();
        }

        return view($module)->with(['selection' => $module, 'persona'=>$persona, 'form'=>$form]);

    }
}

