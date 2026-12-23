<?php

namespace App\Jobs;

use App\Models\Fatura;
use App\Models\Pedido;
use App\Services\TaxaService;

class FecharMes
{
    public function handle(TaxaService $taxas): void
    {
        $totalTaxas = 0;
        foreach (Pedido::where('status', 'pago')->cursor() as $pedido) {
            $totalTaxas += $taxas->calcular($pedido->valor_centavos);
        }
        Fatura::create(['total_taxas_centavos' => $totalTaxas]);
    }
}
