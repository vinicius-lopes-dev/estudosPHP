<?php
/*
 * Gabarito — Exercício 17: Os Quadrados
 * Bônus — Iniciante
 */

$soma = 0;

for ($i = 1; $i <= 10; $i++) {
    $quadrado = $i * $i;
    echo "$i ao quadrado = $quadrado\n";
    $soma += $quadrado;
}

echo "Soma dos quadrados: $soma\n";
