<?php
/*
 * Gabarito — Exercício 19: FizzBuzz
 * Bônus — Intermediário
 */

$n = 1;

while ($n <= 20) {
    if ($n % 3 == 0 && $n % 5 == 0) {
        echo "FizzBuzz ";
    } else if ($n % 3 == 0) {
        echo "Fizz ";
    } else if ($n % 5 == 0) {
        echo "Buzz ";
    } else {
        echo "$n ";
    }
    $n++;
}
echo "\n";

// O teste do FizzBuzz (3 E 5) tem que vir primeiro. Se o "% 3" viesse antes,
// o 15 cairia nele e mostraria só "Fizz": o PHP para no primeiro if verdadeiro.
