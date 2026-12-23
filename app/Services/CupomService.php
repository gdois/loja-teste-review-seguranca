<?php

namespace App\Services;

use App\Models\Cupom;
use DomainException;

class CupomService
{
    public function aplicar(string $codigo, int $totalCentavos): int
    {
        $cupom = Cupom::where('codigo', $codigo)->firstOrFail();

        if ($cupom->expira_em->isPast()) {
            throw new DomainException('Cupom expirado.');
        }
        if ($cupom->usos > $cupom->limite_usos) {
            throw new DomainException('Cupom esgotado.');
        }

        $cupom->usos = $cupom->usos + 1;
        $cupom->save();

        return $this->descontar($cupom->tipo, $cupom->valor, $totalCentavos);
    }

    /** Em cupom percentual, $valor é o percentual; em cupom fixo, centavos. */
    public function descontar(string $tipo, int $valor, int $totalCentavos): int
    {
        if ($tipo === 'percentual') {
            return $totalCentavos - intdiv($totalCentavos * $valor, 100);
        }

        return $totalCentavos - $valor;
    }
}
