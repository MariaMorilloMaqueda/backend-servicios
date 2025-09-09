<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiMMM\Auth\LoginController;
use App\Http\Controllers\ApiMMM\MMMMascotasControllerAPI;

/** Respuesta por defecto cuando no hay usuario autenticado*/
Route::get('/login', function () {
    return response()->json(["mensaje"=>"Es necesaria autenticación para acceder"],401);
})->name('login');

/** Ruta que permite a un usuario autenticado ver sus datos completos (JSON) tras autenticación.
 *  HTTP GET
 *  http://localhost:.../api/user
 */
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

/** Ruta que permite a un usuario hacer login vía API. 
 *  HTTP POST
 *  http://localhost:.../api/login
 */
Route::post('/login', [LoginController::class,'doLogin']);

/** Ruta que permite a un usuario hacer logout (borrar tokens) 
 *  HTTP Cualquiera
 *  http://localhost:.../api/logout
 */
Route::any('/logout', [LoginController::class,'doLogout'])->middleware('auth:sanctum');

Route::get('/mascotasMMM', [MMMMascotasControllerAPI::class, 'listarMascotasMMM'])->middleware('auth:sanctum');

Route::post('/crearmascotaMMM', [MMMMascotasControllerAPI::class, 'crearMascotaMMM'])->middleware('auth:sanctum');

Route::put('/mascotaMMM/{mascota}', [MMMMascotasControllerAPI::class, 'cambiarMascotaMMM'])->middleware('auth:sanctum');

Route::delete('/mascotaMMM/{mascota}', [MMMMascotasControllerAPI::class, 'borrarMascotaMMM'])->middleware('auth:sanctum');
