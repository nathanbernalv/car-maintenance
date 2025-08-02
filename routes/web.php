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
use \App\Http\Controllers\UsuarioController;


session_start(['carmaint']);

Route::get('/', function (Request $req) {

    //if (!AuthenticationController::sessionUser()) {
        return redirect('/login');
    //}
    \Log::debug('MAIN');
    return MenuController::sendForm('main');

});

Route::get('/login', function (Request $req) {
    $_SESSION["user_session"] = null;    
    return view('/login');
});

Route::post('/login', function (Request $req) {

    if (isset($_SESSION["user_session"])) {
        \Log::debug("Usuario logueado ".$_SESSION["user_session"]);
    } else {
        \Log::debug('Sesión no iniciada.');
    }

    $dataOut = ["status"=>"success"];
    $viewOut = "main";

    $user = $req->input("user");
    $pass = $req->input("pass");

    $usuario = AuthenticationController::checkLogin($user, $pass);
    \Log::debug(encode($pass, env('AGRO_KEY')));
    if (!$user || !$pass || !$usuario) {
        $dataOut = ["status"=>"error", "msg"=>"Credenciales incorrectas.", ];
        return view("login")->with($dataOut);
    }

    $accesos = get_accesos($usuario->usuario_id);

    $form = FormController::getDashboard();

    return view($viewOut, ["selection"=>"main", "persona"=>$usuario->persona, "form" => $form, 'usuario'=>$usuario ])->with($dataOut);

});

// Ruta para menu. controlador verifica sesión y redirige
Route::get('/option/{module}', [MenuController::class, 'sendForm']);

Route::get('/logout', function (Request $req) {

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
Route::post('/faena-supervisor-get/{faena_id}', [FaenaController::class, 'getFaenaSupervisor']);
Route::post('/faena-supervisor-unset/{supervisor_id}', [FaenaController::class, 'unsetFaenaSupervisor']);
Route::post('faena-gasto-get/{faena_id}', [FaenaController::class, 'getGastoList']);

Route::post('/supervisor-busqueda', [FaenaController::class, 'searchSupevisor']);
Route::post('/faena-supervisor-set', [FaenaController::class, 'setFaenaSupervisor']);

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

Route::get('/usuario-list', [UsuarioController::class, 'getList']);
Route::post('/usuario-set', [UsuarioController::class, 'set']);
Route::post('/usuario-get/{usuario_id}', [UsuarioController::class, 'get']);


