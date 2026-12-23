<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    public function index(Request $request)
    {
        return view('pedidos.index', [
            'pedidos' => Pedido::where('cliente_id', $request->user()->id)->latest()->paginate(20),
        ]);
    }
}
