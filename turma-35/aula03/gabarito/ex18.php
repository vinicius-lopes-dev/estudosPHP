<?php
/*
 * Gabarito — Exercício 18: Classificando Triângulos
 * Nível 4 — Desafio
 */

$a = readline("Lado A: ");
$b = readline("Lado B: ");
$c = readline("Lado C: ");

$formaTriangulo = $a < $b + $c && $b < $a + $c && $c < $a + $b;

if ($formaTriangulo) {
    if ($a == $b && $b == $c) {
        echo "Triângulo Equilátero\n";
    } else if ($a == $b || $a == $c || $b == $c) {
        echo "Triângulo Isósceles\n";
    } else {
        echo "Triângulo Escaleno\n";
    }
} else {
    echo "Esses lados não formam um triângulo\n";
}
