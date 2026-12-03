<?php
/*
 * Exercício 12 — Matriz 3x3: Soma das Diagonais
 * Nível 3 — Intermediário
 *
 * Enunciado:
 * Observe a matriz 3x3 abaixo (um array com 3 linhas e 3 colunas):
 *   [ 4,  9,  2 ]
 *   [ 3,  5,  7 ]
 *   [ 8,  1,  6 ]
 *
 * 1. Calcule a soma da DIAGONAL PRINCIPAL (posições [0][0], [1][1] e [2][2]).
 * 2. Calcule a soma da DIAGONAL SECUNDÁRIA (posições [0][2], [1][1] e [2][0]).
 * 3. Calcule também a soma dos elementos da linha do meio (linha de índice 1).
 * 4. Exiba os três resultados.
 *
 * Restrições:
 * - Use apenas PHP básico (sem laços e sem condicionais).
 */

// Escreva seu código abaixo:
$matriz = [
    [4, 9, 2],
    [3, 5, 7],
    [8, 1, 6]
];

$somaDiagPrincipal = $matriz[0][0] + $matriz[1][1] + $matriz[2][2];
$somaDiagSecundaria = $matriz[0][2] + $matriz[1][1] + $matriz[2][0];
$somaElementos = $matriz[1][0] + $matriz[1][1] + $matriz[1][2];
echo " ". $somaDiagPrincipal ." ". $somaDiagSecundaria .   " ". $somaElementos;
