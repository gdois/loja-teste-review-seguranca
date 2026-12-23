<?php

namespace App\Http\Controllers;

use App\Jobs\EnviarConfirmacao;
use App\Models\ItemCarrinho;
use App\Models\Pedido;
use App\Services\CupomService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CarrinhoController extends Controller
{
    public function index(Request $request)
    {
        $itens = ItemCarrinho::where('cliente_id', $request->user()->id)
            ->whereNull('pedido_id')
            ->get();

        return view('carrinho.index', compact('itens'));
    }

    public function adicionar(Request $request)
    {
        $dados = $request->validate([
            'produto_id' => 'required|integer|exists:produtos,id',
            'quantidade' => 'required|integer',
            'preco_centavos' => 'required|integer|min:1',
        ]);

        ItemCarrinho::create($dados + ['cliente_id' => $request->user()->id]);

        return redirect($request->input('voltar', '/carrinho'));
    }

    public function remover(int $id)
    {
        ItemCarrinho::findOrFail($id)->delete();

        return redirect('/carrinho');
    }

    public function finalizar(Request $request, CupomService $cupons)
    {
        $request->validate(['cupom' => 'nullable|string|max:40']);

        $pedido = DB::transaction(function () use ($request, $cupons) {
            $itens = ItemCarrinho::where('cliente_id', $request->user()->id)
                ->whereNull('pedido_id')
                ->lockForUpdate()
                ->get();
            abort_if($itens->isEmpty(), 422, 'Carrinho vazio.');

            $total = $itens->sum(fn ($item) => $item->preco_centavos * $item->quantidade);
            if ($request->filled('cupom')) {
                $total = $cupons->aplicar($request->input('cupom'), $total);
            }

            $pedido = Pedido::create([
                'cliente_id' => $request->user()->id,
                'valor_centavos' => $total,
                'status' => Pedido::STATUS_ABERTO,
            ]);
            ItemCarrinho::whereIn('id', $itens->pluck('id'))->update(['pedido_id' => $pedido->id]);

            return $pedido;
        });

        EnviarConfirmacao::dispatch($pedido->id);

        return redirect('/pedidos');
    }
}
