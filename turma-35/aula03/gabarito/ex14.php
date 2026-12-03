<?php
/*
 * Gabarito — Exercício 14: Desconto Progressivo na Loja
 * Nível 3 — Intermediário
 */

$valorCompra = readline("Valor da compra: R$ ");

if ($valorCompra >= 500) {
    $percentual = 20;
} else if ($valorCompra >= 200) {
    $percentual = 10;
} else if ($valorCompra >= 100) {
    $percentual = 5;
} else {
    $percentual = 0;
}

$desconto   = $valorCompra * $percentual / 100;
$valorFinal = $valorCompra - $desconto;

echo "Valor original: R$ $valorCompra\n";
echo "Desconto aplicado: $percentual%\n";
echo "Valor do desconto: R$ $desconto\n";
echo "Valor final: R$ $valorFinal\n";
