<?php
/*
 * Exercício 07 — Tabuada
 * Nível 2 — Básico
 *
 * Enunciado:
 * 1. Crie $tabuada = 7.
 * 2. Com while, exiba a tabuada do 7, do 1 ao 10.
 * 3. Teste com outros números.
 *
 * Saída esperada:
 *   7 x 1 = 7
 *   7 x 2 = 14
 *   ...
 *   7 x 10 = 70
 *
 * Restrições:
 * - Use while (sem for, foreach e break).
 */

// Escreva seu código abaixo:

$tabuada = 7;
$contador = 1;

echo "TABUADA DE $tabuada\n";
while ($contador <= 10) {
    $resultado = $contador * $tabuada;
    echo "$tabuada X $contador = $resultado \n";
    $contador++;
}
