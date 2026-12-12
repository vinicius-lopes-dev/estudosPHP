<?php
/*
 * Exercício 20 — Os Números Primos
 * Bônus — Desafio
 *
 * Enunciado:
 * Um número primo só é divisível por 1 e por ele mesmo (2, 3, 5, 7, 11...).
 * 1. Com um for de 2 a 50, teste cada número.
 * 2. Para testar um número, conte quantos divisores ele tem entre 1 e ele
 *    mesmo, com um for de dentro e o operador % (resto 0 = divisor).
 * 3. Se tiver exatamente 2 divisores, ele é primo: exiba na mesma linha.
 * 4. No fim, exiba quantos primos encontrou.
 *
 * Saída esperada:
 *   2 3 5 7 11 13 17 19 23 29 31 37 41 43 47
 *   15 primos entre 2 e 50
 *
 * Restrições:
 * - Use for e foreach (sem do-while, switch e break).
 */

// Escreva seu código abaixo:
$primos = 0;
for ($i = 2; $i <= 50; $i++) {
    $divisivel = 0;
    for ($j = 1; $j <= $i; $j++) {
        if ($i % $j == 0) {
            $divisivel++;
        }
    }
    if ($divisivel == 2) {
        echo "$i ";
        $primos++;
    }
}

echo ".\n" . $primos . " primos entre 2 e 50";
