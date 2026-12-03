<?php
/*
 * Exercício 10 — Percorrendo a Lista de Compras
 * Nível 2 — Básico
 *
 * Enunciado:
 * 1. Use o array $compras abaixo.
 * 2. Com while e um índice ($i), exiba cada item numerado, começando do 1.
 * 3. No final, exiba o total de itens usando count().
 *
 * Saída esperada:
 *   1. Arroz
 *   2. Feijão
 *   3. Café
 *   4. Leite
 *   Total: 4 itens
 *
 * Restrições:
 * - Use while (sem for, foreach e break). Use count() no while, não o número 4 fixo.
 */

$compras = ['Arroz', 'Feijão', 'Café', 'Leite'];


$i = 0;

while ($i < count($compras)) {
    echo ($i + 1) . ". " . $compras[ $i ] ."\n";
    $i++;
}
echo "Total de itens: " . count($compras);;
// Escreva seu código abaixo:
