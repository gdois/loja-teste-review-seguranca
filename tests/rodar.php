<?php

// Teste sem dependências: php tests/rodar.php
require __DIR__ . '/../app/Services/CupomService.php';

$cupons = new App\Services\CupomService();
$casos = [
    ['percentual', 10, 10000, 9000],
    ['percentual', 100, 5000, 0],
    ['fixo', 1500, 10000, 8500],
];
foreach ($casos as [$tipo, $valor, $total, $esperado]) {
    $obtido = $cupons->descontar($tipo, $valor, $total);
    if ($obtido !== $esperado) {
        fwrite(STDERR, "FALHOU: $tipo $valor sobre $total deu $obtido, esperado $esperado\n");
        exit(1);
    }
}
echo count($casos) . " casos ok\n";
