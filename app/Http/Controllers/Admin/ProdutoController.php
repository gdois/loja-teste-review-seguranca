<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use App\Models\Produto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ProdutoController extends Controller
{
    public function importarFoto(Request $request, Produto $produto)
    {
        $dados = $request->validate(['url' => 'required|url']);

        $foto = Http::timeout(10)->get($dados['url'])->throw();
        $destino = storage_path("app/fotos/{$produto->id}.jpg");
        file_put_contents($destino, $foto->body());

        return back();
    }

    public function compactarFotos(Request $request)
    {
        $nome = $request->input('nome', 'fotos');
        exec('cd ' . storage_path('app') . " && zip -r $nome.zip fotos");

        return response()->download(storage_path("app/$nome.zip"));
    }

    public function confirmarPagamento(Pedido $pedido)
    {
        $pedido->update(['status' => Pedido::STATUS_PAGO]);

        return back();
    }
}
