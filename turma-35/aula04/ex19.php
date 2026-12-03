<?php
/*
 * Exercício 19 — FizzBuzz
 * Bônus — Intermediário
 *
 * Enunciado:
 * Um clássico de entrevista de emprego. Com while, de 1 a 20:
 * - múltiplo de 3 E de 5 → exiba "FizzBuzz"
 * - só múltiplo de 3     → "Fizz"
 * - só múltiplo de 5     → "Buzz"
 * - senão                → o próprio número
 * Pegadinha: em que ordem os if precisam estar? Explique num comentário.
 *
 * Saída esperada (em uma linha):
 *   1 2 Fizz 4 Buzz Fizz 7 8 Fizz Buzz 11 Fizz 13 14 FizzBuzz 16 17 Fizz 19 Buzz
 *
 * Restrições:
 * - Use while (sem for, foreach e break).
 */

// Escreva seu código abaixo:

$multiplo = 1;

while ($multiplo <= 20) {
    if (($multiplo % 5 == 0) && ($multiplo % 3 == 0)) {
        echo " FizzBuzz ";
    } else if ($multiplo % 5 == 0) {
        echo " Fizz ";
    } else if ($multiplo % 3 == 0) {
        echo " Buzz ";
    } else {
        echo " " . $multiplo . " ";
    }
    $multiplo++;
}
