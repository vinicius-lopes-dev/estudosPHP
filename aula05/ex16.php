<?php
/*
 * Exercício 16 — Todas as Tabuadas: Um for Dentro do Outro
 * Nível 4 — Desafio
 *
 * Enunciado:
 * Exiba as tabuadas do 1 ao 5, cada uma com um título.
 * 1. Um for "de fora" vai de 1 a 5: é o número da tabuada.
 * 2. Dentro dele, um for "de dentro" vai de 1 a 10: é o multiplicador.
 *    Use outra letra para o contador de dentro ($j), senão os dois brigam
 *    pelo mesmo $i.
 * 3. O for de dentro roda INTEIRO a cada volta do de fora: são 5 x 10 = 50 linhas.
 *
 * Saída esperada:
 *   --- Tabuada do 1 ---
 *   1 x 1 = 1
 *   ...
 *   1 x 10 = 10
 *   --- Tabuada do 2 ---
 *   2 x 1 = 2
 *   ...
 *   --- Tabuada do 5 ---
 *   ...
 *   5 x 10 = 50
 *
 * Restrições:
 * - Use for e foreach (sem do-while, switch e break).
 */

// Escreva seu código abaixo:

for ($i = 1; $i <= 10; $i++) {
    echo "TABUADA DO " . $i . "\n";
    for ($j = 1; $j <= 10; $j++) {
        $resultado = $i * $j;
        echo $i . " X " . $j . " = " . $resultado . "\n";
    }
    echo "\n";
}
