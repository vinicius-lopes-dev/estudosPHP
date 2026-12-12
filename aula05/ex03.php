<?php
/*
 * Exercício 03 — Contagem Regressiva com for
 * Nível 1 — Iniciante
 *
 * Enunciado:
 * 1. Com for, faça uma contagem regressiva de 10 até 1.
 * 2. Depois do laço, exiba "Fogo!".
 * Dica: o contador começa em 10, a condição é "maior ou igual a 1" e o
 * incremento vira decremento ($i--).
 *
 * Saída esperada:
 *   10... 9... 8... 7... 6... 5... 4... 3... 2... 1... Fogo!
 *
 * Restrições:
 * - Use for e foreach (sem do-while, switch e break).
 */

// Escreva seu código abaixo:

for ($i = 10; $i >= 1; $i--) {
    echo "$i ... ";
    if ($i == 1) {
        echo "Fogo!";
    }
}
