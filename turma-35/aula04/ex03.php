<?php
/*
 * Exercício 03 — Primeiro while: Contando de 1 a 10
 * Nível 1 — Iniciante
 *
 * Enunciado:
 * 1. Crie $contador = 1.
 * 2. Com while, exiba os números de 1 a 10, um por linha.
 * 3. Não esqueça de somar 1 no contador a cada volta ($contador++).
 *
 * Saída esperada:
 *   1
 *   2
 *   ...
 *   10
 *
 * Restrições:
 * - Use while (sem for, foreach e break).
 */

// Escreva seu código abaixo:

$contador = 1;
$numero = 10;

while ($contador <= $numero) {
    echo "$contador\n";
    $contador++;
}