<?php
/*
 * Exercício 17 — Os Quadrados
 * Bônus — Iniciante
 *
 * Enunciado:
 * 1. Com for, exiba o quadrado dos números de 1 a 10 ("3 ao quadrado = 9").
 * 2. Some todos os quadrados e exiba o total no fim.
 *
 * Saída esperada:
 *   1 ao quadrado = 1
 *   2 ao quadrado = 4
 *   ...
 *   10 ao quadrado = 100
 *   Soma dos quadrados: 385
 *
 * Restrições:
 * - Use for e foreach (sem do-while, switch e break).
 */

// Escreva seu código abaixo:
$somaQuadrado = 0;
for ($i = 1; $i <= 10; $i++) {
    $resultado = $i ** 2;
    echo $i . " ao quadrado = " . $resultado . "\n";
    $somaQuadrado += $resultado;
}
echo "Soma dos quadrados = " . $somaQuadrado;
