<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use \App\Http\Controllers\AuthenticationController;
use \App\Http\Controllers\MenuController;
use \App\Http\Controllers\FaenaController;
use \App\Http\Controllers\MandanteController;
use \App\Http\Controllers\FormController;
use \App\Http\Controllers\TemporeroController;
use \App\Http\Controllers\ProduccionController;


session_start(['agroharvest']);

Route::get('/', function (Request $req) {

    if (!AuthenticationController::sessionUser()) {
        return redirect('/login');
    }

    return MenuController::sendForm('main');

});

Route::get('/login', function (Request $req) {
    return view('/login');
});

Route::post('/login', function (Request $req) {

    $dataOut = ["status"=>"success"];
    $viewOut = "main";

    $user = $req->input("user");
    $pass = $req->input("pass");

    \Log::debug('User '.$user);
    $usuario = AuthenticationController::checkLogin($user, $pass);
    \Log::debug($usuario);
    if (!$user || !$pass || !$usuario) {
        $dataOut = ["status"=>"error", "msg"=>"Credenciales incorrectas.", ];
        return view("login");
    }
    return view($viewOut, ["selection"=>"main", "persona"=>$usuario->persona])->with($dataOut);

});

// Ruta para menu. controlador verifica sesión y redirige
Route::get('/option/{module}', [MenuController::class, 'sendForm']);

Route::get('/salir', function (Request $req) {

    $_SESSION["user_session"] = null;    
    session_destroy();

    return redirect('/login');

});

Route::get('/faena-list', [FaenaController::class, 'getFaenaList']);
Route::post('/faena-set', [FaenaController::class, 'set']);
Route::post('/faena-unset/{faena_id}', [FaenaController::class, 'unset']);
Route::post('/faena-get/{faena_id}', [FaenaController::class, 'getFaena']);
Route::post('/faena-assistencia-ultima', [FaenaController::class, 'genFaenaUltima']);

Route::post('/faena-turno-produccion', [FaenaController::class, 'getTurnoFaena']);
Route::post('/faena-turno-produccion-form/{faena_id}/{turno_id}', [FaenaController::class, 'getTurnoFaenaProduccion']);
Route::post('/faena-turno-iniciar', [FaenaController::class, 'setFaenaTurnoIniciar']);
Route::post('/faena-turno-finalizar', [FaenaController::class, 'setFaenaTurnoFinalizar']);

Route::post('/produccion-temporero-send', [ProduccionController::class, 'set']);
Route::post('/produccion-temporero-historia', [ProduccionController::class, 'getHistoria']);
Route::post('/produccion-turno-unset', [ProduccionController::class, 'unset']);


Route::get('/mandante-list', [MandanteController::class, 'getMandanteList']);
Route::post('/mandante-set', [MandanteController::class, 'set']);

Route::get('/temporero-list', [TemporeroController::class, 'getTemporeroList']);
Route::get('/temporero-list-asistencia', [TemporeroController::class, 'getTemporeroFaenaList']);
Route::get('/temporero-list-produccion', [TemporeroController::class, 'getTemporeroProduccionList']);
Route::post('/temporero-get/{temporero_id}', [TemporeroController::class, 'getTemporero']);
Route::post('/temporero-set', [TemporeroController::class, 'set']);
Route::post('/temporero-turno-set', [TemporeroController::class, 'setTemporeroFaena']);
Route::post('/temporero-turno-unset', [TemporeroController::class, 'unsetTemporeroFaena']);
Route::post('/temporero-unset/{temporero_id}', [TemporeroController::class, 'unset']);
Route::post('/temporero-busqueda', [TemporeroController::class, 'searchTemporero']);



Route::post('/options-list/{entidad}', [FormController::class, 'getOptions']);
