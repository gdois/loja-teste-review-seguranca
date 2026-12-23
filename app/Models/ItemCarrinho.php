<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemCarrinho extends Model
{
    protected $table = 'itens_carrinho';

    protected $fillable = ['cliente_id', 'pedido_id', 'produto_id', 'quantidade', 'preco_centavos'];

    public function produto(): BelongsTo
    {
        return $this->belongsTo(Produto::class);
    }
}
