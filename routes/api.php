<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\DetallePedidoController;
use App\Http\Controllers\DireccionController;
use App\Http\Controllers\ListaCompraController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\ItemsCarritoController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;



//Pedido
//Para obtener todos los pedidos
Route::get('/pedido', [PedidoController::class, 'index']);
//Para obtener un pedido concreto
Route::get('/pedido/{pedido}', [PedidoController::class, 'show']);
//Para eliminar un pedido
Route::delete('/pedido/{pedido}', [PedidoController::class, 'destroy']);
//Insertar un pedido
Route::post('/pedido', [PedidoController::class, 'store']);
//Actualizar un pedido
Route::put('/pedido/{pedido}', [PedidoController::class, 'update']);

//Producto
Route::apiResource('producto', ProductoController::class);
//Categoria
Route::apiResource('categoria', CategoriaController::class);
//Carrito
Route::apiResource('carrito', CarritoController::class);
//DetallePedido
Route::apiResource('detalle_pedido', DetallePedidoController::class);
//Direccion
Route::apiResource('direccion', DireccionController::class);
//ListaCompra
Route::apiResource('lista_compra', ListaCompraController::class);
//Categoria
Route::apiResource('categoria', CategoriaController::class);
//ItemsCarrito
Route::apiResource('items_carrito', ItemsCarritoController::class);
//User
//Route::apiResource('user', UserController::class);
Route::post('/user', [UserController::class, 'store']);
Route::post('/user/login', [UserController::class, 'verify']);
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user/logout', [UserController::class, 'logout']);
});
Route::get('/user', [UserController::class, 'index']);
Route::get('/user/{user}', [UserController::class, 'show']);
Route::put('/user/{user}', [UserController::class, 'update']);
Route::delete('/user/{user}', [UserController::class, 'destroy']);
