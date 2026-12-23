<?php

namespace App\Services;

class TaxaService
{
    /** Devolve a taxa em centavos. */
    public function calcular(int $valorCentavos): int
    {
        return intdiv($valorCentavos * 3, 100);
    }
}
