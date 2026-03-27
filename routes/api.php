<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProductosController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
/*
 * LOGIN
 * */
Route::post('/login', [LoginController::class, 'login']);

/*
 * PRODUCTOS
 * */
Route::middleware('auth:sanctum')->prefix('productos')->group(function () {
    Route::get('/', [ProductosController::class, 'mostrarProductos']);
    Route::get('/{id_producto}', [ProductosController::class, 'buscarProducto']);
    Route::post('/', [ProductosController::class, 'registrarProducto']);
    Route::put('/{id_producto}', [ProductosController::class, 'actualizarProducto']);
    Route::delete('/{id_producto}', [ProductosController::class, 'eliminarProducto']);
});
