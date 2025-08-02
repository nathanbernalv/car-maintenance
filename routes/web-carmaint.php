<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use \App\Http\Controllers\RecepcionController;
use \App\Http\Controllers\UsuarioController;
use \App\Http\Controllers\FabricanteController;
use \App\Http\Controllers\PersonaController;
use \App\Http\Controllers\MovilController;
use \App\Http\Controllers\MenuController;
use \App\Http\Controllers\ItemController;
use \App\Http\Controllers\PresupuestoController;
use \App\Http\Controllers\FileController;
use \App\Http\Controllers\ServicioController;
use \App\Http\Controllers\RecepcionServicioController;

Route::post('/recepcion-id', [RecepcionController::class, 'getRecepcion']);

Route::post('/recepcion-edit/{recepcion_id}', [RecepcionController::class, 'edit']);
Route::post('/recepcion-cierre/{recepcion_id}', [RecepcionController::class, 'closeOptions']);
Route::post('/recepcion-cierre-apply/{recepcion_id}', [RecepcionController::class, 'setClose']);


Route::post('/recepcion-set', [RecepcionController::class, 'setRecepcion']);
Route::post('/recepcion-unset/{recepcion_id}', [RecepcionController::class, 'unsetRecepcion']);
Route::post('/recepcion-servicio-check', [RecepcionController::class, 'setServiciocheck']);
Route::post('/recepcion-servicio-get-id/{recepcionServicioId}', [RecepcionController::class, 'getServicioId']);
Route::post('/recepcion-servicio-interaccion', [RecepcionController::class, 'getServicio']);
Route::post('/presupuesto-servicio-aprobado/{recepcionId}', [PresupuestoController::class, 'getPresupuestoServicioAprobado']);
Route::post('/recepcion-next/{recepcion_id}', [RecepcionController::class, 'next']);
Route::post('/recepcion-prev/{recepcion_id}', [RecepcionController::class, 'prev']);
Route::post('/recepcion-set-id/{recepcion_id}', [RecepcionController::class, 'setRecepcionEdit']);
Route::post('recepcion-item-add', [RecepcionController::class, 'setRecepcionItem']);
Route::post('/recepcion-item-unset/{recepcion_item_id}', [RecepcionController::class, 'unsetRecepcionItem']);
Route::post('/recepcion-insumos-get/{recepcion_id}', [RecepcionController::class, 'getRecepcionInsumosCheck']);
Route::post('/presupuesto-check-unset/{recepcion_check_imagen_id}', [RecepcionController::class, 'unsetRecepcionCheckImagen']);
Route::post('/presupuesto-set-sancion/{recepcionId}', [PresupuestoController::class, 'setRecepcionSancion']);
Route::post('/presupuesto-item-observacion-list/{presupuestoItemId}', [PresupuestoController::class, 'getItemObservacionList']);
Route::post('/presupuesto-item-observacion-set', [PresupuestoController::class, 'setItemObservacion']);
Route::post('/presupuesto-item-observacion-unset/{presupuestoItemObservacionId}', [PresupuestoController::class, 'unsetItemObservacion']);
Route::post('/presupuesto-item-imagen-list/{presupuestoItemId}', [PresupuestoController::class, 'getItemImagenList']);
Route::post('/presupuesto-item-imagen-unset/{presupuestoItemImagenId}', [PresupuestoController::class, 'unsetItemImagen']);

Route::post('/presupuesto-cotizacion-radio-list/{recepcion_id}', [PresupuestoController::class, 'getRecepcionPresupuestoRadio']);

Route::post('/recepcion-check-item-add', [RecepcionController::class, 'setRecepcionItemCheck']); // setRecepcionItemCheck
Route::post('/recepcion-check-item-get', [RecepcionController::class, 'getRecepcionItemCheck']);
Route::post('/recepcion-check-item-unset', [RecepcionController::class, 'unsetRecepcionItemCheck']);
Route::post('/recepcion-check-item-img/{recepcionItemId}', [RecepcionController::class, 'getRecepcionCheckImagen']); // CHECK getRecepcionCheckImagen
Route::post('/recepcion-servicio-check-img/{servicioId}', [RecepcionController::class, 'getRecepcionCheckImagen']); // CHECL getRecepcionCheckImagen


Route::post('/recepcion-item-list', [RecepcionController::class, 'getRecepcionItem']);
Route::post('/recepcion-servicio-add', [RecepcionController::class, 'setRecepcionServicio']);

Route::post('/recepcion-asignacion-list/{recepcionId}', [RecepcionController::class, 'getAsignacionList']);
Route::post('/recepcion-entrega/{recepcion_id}', [RecepcionController::class, 'setEntrega']);
Route::post('/recepcion-detail/{recepcion_id}', [RecepcionController::class, 'showDetail']);
Route::post('/recepcion-comentario-set/{entity}', [RecepcionController::class, 'addComentario']);
Route::post('/recepcion-status/{recepcion_id}', [RecepcionController::class, 'setEstado']);
Route::post('/recepcion-comentario-list/{entity}', [RecepcionController::class, 'getComentario']);
Route::post('/recepcion-comentario-unset/{entity}', [RecepcionController::class, 'removeComentario']);

Route::get('/recepcion-print/{recepcion_id}', [RecepcionController::class, 'printRececpion']);
Route::get('/recepcion-observaciones-get/{recepcion_id}', [RecepcionController::class, 'getRecepcionObservacion']);
Route::post('/recepcion-observaciones-edit/{recepcion_id}', [RecepcionController::class, 'getRecepcionRevisionObservacion']);
Route::post('/recepcion-observaciones-add/{recepcion_id}', [RecepcionController::class, 'setRecepcionRevisionObservacion']);

Route::get('/recepcion-detail/{recepcion_id}', [RecepcionController::class, 'showDetail']);

Route::post('/checklist-list-get', [RecepcionController::class, 'getRecepcionChecklist']);
Route::post('/checklist-get', [RecepcionController::class, 'getRecepcionCheckList_']);

Route::post('/movil-patente-check', [RecepcionController::class, 'getRecepcionMovilPatente']);
Route::post('/work-recepcion', [RecepcionController::class, 'showWork']);

Route::post('/persona-rut-check', [PersonaController::class, 'getPersonaRut']);

Route::post('/fabricante-modelo-set', [FabricanteController::class, 'addModelo']);

Route::post('/presupuesto-set', [PresupuestoController::class, 'setPresupuesto']);
Route::post('/presupuesto-actualizar', [PresupuestoController::class, 'updatePresupuesto']);
Route::post('/presupuesto-list/{recepcion_id}', [PresupuestoController::class, 'getPresupuestoRecepcion']);
Route::post('/presupuesto-edit/{recepcion_id}', [PresupuestoController::class, 'edit']);
Route::post('/presupuesto-print/{presupuesto_id}', [PresupuestoController::class, 'genPresupuestoPrint']);
Route::post('/presupuesto-select/{recepcion_id}', [PresupuestoController::class, 'getPresupuestoSelect']);
Route::post('/presupuesto-servicio-producto-busqueda', [ItemController::class, 'getBusqueda2']);
Route::post('/presupuesto-nuevo-gen/{recepcion_id}', [PresupuestoController::class, 'genPresupuesto']);


Route::post('/servicio-producto-filtro', [PresupuestoController::class, 'getFilter']);
Route::post('/servicio-producto-busqueda', [ItemController::class, 'getBusqueda']);
Route::post('/presupuesto-item-add/{item_id}/{cantidad}', [PresupuestoController::class, 'addItem']);
Route::post('/presupuesto-item-unset/{presupuesto_item_id}', [PresupuestoController::class, 'unsetPresupuestoItem']);
Route::post('/presupuesto-item-on/{presupuesto_item_id}', [PresupuestoController::class, 'onPresupuestoItem']);
Route::post('/presupuesto-item-unset/{item_id}/{index}', [PresupuestoController::class, 'unsetItem']);
Route::post('/presupuesto-item-set', [PresupuestoController::class, 'setItem']);
Route::post('/presupuesto-item-flag-set', [PresupuestoController::class, 'setItemFlag']);

Route::post('/presupuesto-item-list/{presupuesto_id}/{borrador_flag}', [PresupuestoController::class, 'presupuesto-servicio-producto-busqueda
']);
Route::post('/presupuesto-item-list/{presupuesto_id}', [PresupuestoController::class, 'getItem']);

Route::post('/item-nuevo', [ItemController::class, 'showNuevo']);
Route::post('/item-set', [ItemController::class, 'set']);
Route::post('/item-unset/{item_id}', [ItemController::class, 'unsetItem']);
Route::post('/item-buscar', [ItemController::class, 'searchItem']);

Route::post('/option/{modulo}', [MenuController::class, 'sendForm']);

Route::post('/upload-file/{entidad}/{id}', [FileController::class, 'getFile']);
Route::post('/upload-file-recepcion-check', [FileController::class, 'setRecepcionCheckImg']);
Route::post('/upload-file-presupuesto-item', [FileController::class, 'setPresupuestoItemImg']);

Route::post('/list-file-edit/{entidad}', [FileController::class, 'getFileListEdit']);
Route::post('/list-file/{entidad}', [FileController::class, 'getFileList']);
Route::post('/remove-file/{entity}/{index}', [FileController::class, 'removeFile']);
Route::post('/set-imagen-comment/{entity}/{itemId}', [FileController::class, 'setFileComentario']);

Route::post('/presupuesto-img-list/{presupuestoId}', [FileController::class, 'getPresupuestoImg']);
Route::post('/presupuesto-img-remove/{presupuestoId}', [PresupuestoController::class, 'unsetPresupuestoImg']);
Route::post('/presupuesto-img-upload/{presupuestoId}', [PresupuestoController::class, 'setPresupuestoImg']);
Route::post('/presupuesto-edit-att-set/{presupuestoId}', [PresupuestoController::class, 'setPresupuestoAttr']);

Route::post('/servicio-buscar', [ServicioController::class, 'search']);
Route::post('/check-servicio-buscar', [RecepcionController::class, 'checkItemSearch']);

Route::post('/recepcion-servicio-observacion-set/{recepcionServicioId}', [RecepcionServicioController::class, 'setServicioObservacion']);
Route::post('/recepcion-servicio-observacion-get/{recepcionServicioId}', [RecepcionServicioController::class, 'getServicioObservacion']);

Route::post('/procedimiento-accion-set/{presupuestoItemId}', [PresupuestoController::class, 'setProcedimientoAccion']);
Route::post('/procedimiento-tiempo-get/{presupuestoItemId}', [PresupuestoController::class, 'getProcedimientoTiempo']);

Route::post('/recepcion-checklist-observacion/{recepcionChecklistId}', [RecepcionController::class, 'getChecklistObservacion']);
Route::post('/recepcion-checklist-observacion-set/{recepcionChecklistId}', [RecepcionController::class, 'setRecepcionChecklist']);
Route::post('/recepcion-checklist-observacion-get', [RecepcionController::class, 'getRecepcionChecklistRev']);

Route::post('/buscar-usuario-asignar', [UsuarioController::class, 'getUsuarioAsignar']);
Route::post('/recepcion-usuario-set/{recepcionIs}', [RecepcionController::class, 'setRecepcionUsuario']);
Route::post('/recepcion-usuario-unset/{recepcionIs}', [RecepcionController::class, 'unsetRecepcionUsuario']);

Route::post('/presupuesto-item-price-set/{presupuestoItemId}', [PresupuestoController::class, 'setItemPrice']);
Route::post('/presupuesto-item-price-get/{presupuestoItemId}', [PresupuestoController::class, 'getItemPrice']);
