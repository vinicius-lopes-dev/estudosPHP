<?php
/*
 * Gabarito — Exercício 05: Caça ao Erro: O Laço que Nunca Para
 * Nível 1 — Iniciante
 */

$volta = 1;

while ($volta <= 5) {
    echo "Volta $volta\n";
    $volta++;
}

// Faltava o $volta++. Sem ele, $volta fica 1 para sempre, a condição
// $volta <= 5 é sempre verdadeira e o laço nunca termina (laço infinito).
