<?php
/*
 * Gabarito — Exercício 16: Todas as Tabuadas: Um for Dentro do Outro
 * Nível 4 — Desafio
 */

for ($i = 1; $i <= 5; $i++) {
    echo "--- Tabuada do $i ---\n";
    for ($j = 1; $j <= 10; $j++) {
        $produto = $i * $j;
        echo "$i x $j = $produto\n";
    }
}
