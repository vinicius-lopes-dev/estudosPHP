<?php
/*
 * Exercício 11 — Bilheteria do Cinema
 * Nível 3 — Intermediário
 *
 * Enunciado:
 * O ingresso custa R$ 30. Paga MEIA (R$ 15) quem tem menos de 18 anos
 * OU 60 anos ou mais.
 * 1. Com while, percorra o array $idades abaixo.
 * 2. Para cada pessoa, exiba "Pessoa 1 (15 anos): meia - R$ 15" ou
 *    "... inteira - R$ 30" (use if/else com ||).
 * 3. Some o valor de todos os ingressos e exiba o total no final.
 *
 * Saída esperada:
 *   Pessoa 1 (15 anos): meia - R$ 15
 *   Pessoa 2 (34 anos): inteira - R$ 30
 *   Pessoa 3 (67 anos): meia - R$ 15
 *   Pessoa 4 (22 anos): inteira - R$ 30
 *   Pessoa 5 (10 anos): meia - R$ 15
 *   Total: R$ 105
 *
 * Restrições:
 * - Use while (sem for, foreach e break).
 */

$idades = [15, 34, 67, 22, 10];

$i = 0;
$somaIngressos = 0;

while ($i < count($idades)) {
    if ($idades[$i] < 18 || $idades[$i] >= 60) {
        $ingresso = 15;
        $tipoIngresso = "meia";
    } else {
        $ingresso = 30;
        $tipoIngresso = "inteira";
    }
    $somaIngressos = $somaIngressos + $ingresso;
    echo "Pessoa " . ($i + 1) . " (" . $idades[$i] . " anos): " . $tipoIngresso . " - R$" . $ingresso . "\n";
    $i++;
}

echo "Total: R$ $somaIngressos";

// Escreva seu código abaixo:
