<?php
/*
 * Exercício 02 — De 2 em 2
 * Nível 1 — Iniciante
 *
 * Enunciado:
 * 1. Com for, exiba os números de 0 a 20, de 2 em 2, na mesma linha.
 * 2. Depois, com outro for, exiba de 5 em 5, de 0 a 50.
 * Dica: o incremento não precisa ser $i++. Pode ser $i += 2.
 *
 * Saída esperada:
 *   0 2 4 6 8 10 12 14 16 18 20
 *   0 5 10 15 20 25 30 35 40 45 50
 *
 * Restrições:
 * - Use for e foreach (sem do-while, switch e break).
 */

// Escreva seu código abaixo:

for ($i = 0; $i <= 20; $i += 2) {
    echo $i . " ";
}

echo "\n";

for ($i = 0; $i <= 50; $i += 5) {
    echo $i . " ";
}
