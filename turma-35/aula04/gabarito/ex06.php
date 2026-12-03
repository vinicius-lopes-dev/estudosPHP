<?php
/*
 * Gabarito — Exercício 06: Só os Pares
 * Nível 2 — Básico
 */

$numero = 0;

while ($numero <= 20) {
    if ($numero % 2 == 0) {
        echo "$numero ";
    }
    $numero++;
}
echo "\n";

// Desafio extra: sem if, de 2 em 2
$numero = 0;
while ($numero <= 20) {
    echo "$numero ";
    $numero += 2;
}
echo "\n";
