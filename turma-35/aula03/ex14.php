<?php
/*
 * Exercício 14 — Desconto Progressivo na Loja
 * Nível 3 — Intermediário
 *
 * Enunciado:
 * A loja dá desconto de acordo com o valor da compra:
 *    - R$ 500 ou mais → 20% de desconto
 *    - R$ 200 ou mais → 10% de desconto
 *    - R$ 100 ou mais → 5% de desconto
 *    - abaixo disso   → sem desconto
 *
 * 1. Use readline() para pedir o valor da compra.
 * 2. Usando if / else if / else, descubra o percentual de desconto e guarde
 *    em $percentual (ex.: 20, 10, 5 ou 0).
 * 3. Depois das condições, calcule o valor do desconto e o valor final.
 * 4. Exiba um resumo: valor original, percentual, desconto e valor final.
 *
 * Restrições:
 * - Use apenas PHP básico (if / else if / else, sem laços).
 */

// Escreva seu código abaixo:

$compra = (float) trim(readline("Digite o valor da compra: R$ "));

if ($compra >= 500) {
    $percentual = 20;
} else if ($compra >= 200) {
    $percentual = 10;
} else if ($compra >= 100) {
    $percentual = 5;
} else {
    $percentual = 0;
}

$valorDesconto = $compra * ($percentual / 100);
$valorFinal = $compra - $valorDesconto;

echo "\n--- Resumo da Compra ---\n";
echo "Valor original: R$ " . number_format($compra, 2, ',', '.') . "\n";
echo "Percentual de desconto: {$percentual}%\n";
echo "Desconto: R$ " . number_format($valorDesconto, 2, ',', '.') . "\n";
echo "Valor final: R$ " . number_format($valorFinal, 2, ',', '.') . "\n";