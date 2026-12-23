<?php

use App\Http\Controllers\PedidoController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/pedidos', [PedidoController::class, 'index']);
});
