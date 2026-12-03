<?php
/*
 * Exercício 04 — Contagem Regressiva
 * Nível 1 — Iniciante
 *
 * Enunciado:
 * 1. Com while, faça uma contagem regressiva de 10 até 1.
 * 2. Depois do laço, exiba "Fogo!".
 * Dica: desta vez o contador começa em 10 e DIMINUI ($contador--).
 *
 * Saída esperada:
 *   10... 9... 8... 7... 6... 5... 4... 3... 2... 1... Fogo!
 *
 * Restrições:
 * - Use while (sem for, foreach e break).
 */

// Escreva seu código abaixo:

$contador = 10;
$numero = 1;

while ($contador >= $numero) {
    echo "$contador... ";
    $contador--;
    if ($contador == 0) {
        echo " Fogo!";
    }
}
