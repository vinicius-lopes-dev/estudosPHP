<?php
/*
 * Gabarito — Exercício 04: A Tabuada de Qualquer Número
 * Nível 1 — Iniciante
 */

$n = trim(readline("Qual é o número? "));

for ($i = 1; $i <= 10; $i++) {
    $produto = $n * $i;
    echo "$n x $i = $produto\n";
}
