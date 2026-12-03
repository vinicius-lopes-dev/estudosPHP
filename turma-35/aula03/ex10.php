<?php
/*
 * Exercício 10 — Positivo, Negativo ou Zero
 * Nível 2 — Básico
 *
 * Enunciado:
 * 1. Use readline() para pedir um número ao usuário.
 * 2. Usando if / else if / else, exiba:
 *    - "O número X é positivo" se for maior que 0;
 *    - "O número X é negativo" se for menor que 0;
 *    - "O número é zero"       caso contrário.
 * 3. Em seguida, usando um novo if, exiba também "X é maior que 100"
 *    quando for o caso.
 *
 * Restrições:
 * - Use apenas PHP básico (if / else if / else, sem laços).
 */

// Escreva seu código abaixo:

$numero = (int)trim(readline("Digite um número: "));

if ($numero > 0) {
    echo "o numero $numero é positivo\n";
} else if ($numero < 0) {
    echo "o numero $numero é negativo\n";
} else if ($numero == 0) {
    echo "o numero $numero é zero";
};

if ($numero > 100) {
    echo "o numero $numero é maior que 100";
};