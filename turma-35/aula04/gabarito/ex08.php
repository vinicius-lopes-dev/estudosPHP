<?php
/*
 * Gabarito — Exercício 08: Somando de 1 a 100
 * Nível 2 — Básico
 */

$soma = 0;
$numero = 1;

while ($numero <= 100) {
    $soma += $numero;
    $numero++;
}

echo "A soma de 1 a 100 é $soma\n";

// Com $soma = 0 dentro do laço, a soma é zerada a cada volta e o resultado
// final é só o último número (100).
