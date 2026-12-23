<?php

use App\Http\Controllers\Admin\ProdutoController;
use App\Http\Controllers\CarrinhoController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\PerfilController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/pedidos', [PedidoController::class, 'index']);
    Route::get('/carrinho', [CarrinhoController::class, 'index']);
    Route::post('/carrinho', [CarrinhoController::class, 'adicionar']);
    Route::delete('/carrinho/{id}', [CarrinhoController::class, 'remover']);
    Route::post('/carrinho/finalizar', [CarrinhoController::class, 'finalizar']);
    Route::put('/perfil', [PerfilController::class, 'atualizar']);
});

Route::prefix('admin')->group(function () {
    Route::post('/produtos/{produto}/foto', [ProdutoController::class, 'importarFoto']);
    Route::post('/fotos/compactar', [ProdutoController::class, 'compactarFotos']);
    Route::post('/pedidos/{pedido}/confirmar', [ProdutoController::class, 'confirmarPagamento']);
});
