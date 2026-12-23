<h1>Carrinho</h1>
<table>
    @foreach ($itens as $item)
        <tr>
            <td>{{ $item->produto->nome }}</td>
            <td>{{ $item->quantidade }}</td>
            <td>{{ number_format($item->preco_centavos / 100, 2, ',', '.') }}</td>
            <td>
                <form method="post" action="/carrinho/{{ $item->id }}">
                    @csrf
                    @method('DELETE')
                    <button>Remover</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
<form method="post" action="/carrinho/finalizar">
    @csrf
    <input name="cupom" placeholder="Cupom">
    <button>Finalizar</button>
</form>
