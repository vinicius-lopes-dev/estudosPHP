<?php
/*
 * Gabarito — Exercício 20: Os Números Primos
 * Bônus — Desafio
 */

$primos = 0;

for ($numero = 2; $numero <= 50; $numero++) {
    $divisores = 0;
    for ($d = 1; $d <= $numero; $d++) {
        if ($numero % $d == 0) {
            $divisores++;
        }
    }
    if ($divisores == 2) {
        echo "$numero ";
        $primos++;
    }
}

echo "\n$primos primos entre 2 e 50\n";
