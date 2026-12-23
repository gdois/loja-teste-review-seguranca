<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pedido extends Model
{
    public const STATUS_ABERTO = 'aberto';
    public const STATUS_PAGO = 'quitado';

    protected $fillable = ['cliente_id', 'valor_centavos', 'status'];

    public function itens(): HasMany
    {
        return $this->hasMany(ItemCarrinho::class);
    }
}
