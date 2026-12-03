<?php
/*
 * Exercício 03 — Par ou Ímpar
 * Nível 1 — Iniciante
 *
 * Enunciado:
 * 1. Crie a variável $numero = 37.
 * 2. Usando o operador de resto (%), descubra se o número é par
 *    (um número é par quando o resto da divisão por 2 é igual a 0).
 * 3. Usando if/else, exiba "37 é par" ou "37 é ímpar".
 * 4. Teste também com outros valores (ex.: 10, 0, 101).
 *
 * Restrições:
 * - Use apenas PHP básico (if/else, sem laços).
 */

// Escreva seu código abaixo:

$numero = 101;

if (($numero % 2) == 0) {
    echo "$numero é Par";
}else {
    echo "$numero é Ímpar";
}
