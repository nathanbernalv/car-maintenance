<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\UsuarioModel;
use App\Models\PersonaModel;
use Illuminate\View\View;

class MenuController extends Controller
{
    
    static function sendForm($module, Request $req) {

        if (!$usuario = AuthenticationController::sessionUser()) {
            return redirect('/login');
        }
    
        \Log::debug($usuario);
        //$usuario = UsuarioModel::find(decode($_SESSION["user_session"], env('AGRO_KEY')));
        $persona = PersonaModel::find($usuario->persona_id);

        $removeSession = RecepcionController::removeSessionRecepcion();
        \Log::debug($removeSession);
        
        if ($module == 'car-reception') {
            $form = FormController::getRecepcionForm($req);
        } else if ($module == 'work') {
            $form = FormController::getWorkForm($req);
        } else if ($module == 'main') {
            $form = FormController::getDashboard();
        } else if ($module == 'mandante') {
            $form = FormController::getMandanteForm();
        } else if ($module == 'temporero') {
            $form = FormController::getTemporeroForm();
        } else if ($module == 'produccion') {
            $form = FormController::getProduccionForm();
        } else if ($module == 'asistencia') {
            $form = FormController::getAsistenciaForm();
        } else if ($module == 'usuario') {
            $form = FormController::getUsuarioForm();
        } else if ($module == 'admin') {
            $form = FormController::getAdminForm($req);
        } else if ($module == 'item-new') {
            $form = FormController::getItemEditForm($req);
//        } else if ($module == 'budget-edit') {
//            $form = FormController::getPresupuestoEditForm($req);
        } else if ($module == 'car-reception-checklist') {
            $form = FormController::getRecepcionChecklist();
        }

        return view($module)->with([ 'selection' => $module, 'persona'=>$persona, 'form'=>$form, 'usuario'=>$usuario ]);

    }
}

