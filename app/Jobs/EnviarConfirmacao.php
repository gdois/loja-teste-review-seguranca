<?php

namespace App\Jobs;

use App\Models\Cliente;
use App\Models\Pedido;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class EnviarConfirmacao implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(private int $pedidoId)
    {
    }

    public function handle(): void
    {
        try {
            $pedido = Pedido::findOrFail($this->pedidoId);
            $cliente = Cliente::findOrFail($pedido->cliente_id);
            Mail::raw("Recebemos o pedido {$pedido->id}.", function ($mensagem) use ($cliente) {
                $mensagem->to($cliente->email)->subject('Pedido recebido');
            });
        } catch (\Throwable $e) {
        }
    }
}
