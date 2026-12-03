<?php
/*
 * Exercício 17 — Par ou Ímpar com Ternário
 * Bônus — Iniciante
 *
 * Enunciado:
 * 1. Com while, percorra os números de 1 a 10.
 * 2. Use um TERNÁRIO (da aula 03) para guardar 'par' ou 'ímpar' numa variável.
 * 3. Exiba "1 é ímpar", "2 é par"...
 *
 * Saída esperada:
 *   1 é ímpar
 *   2 é par
 *   ...
 *   10 é par
 *
 * Restrições:
 * - Use while (sem for, foreach e break).
 */

// Escreva seu código abaixo:

$i = 1;

while ($i <= 10) {
    $parImpar = ($i % 2 == 0) ? "Par" : "Impar";
    echo "$i é $parImpar\n";
    $i++;
}
