<?php
/*
 * Exercício 11 — O Estoque da Papelaria
 * Nível 3 — Intermediário
 *
 * Enunciado:
 * O array $estoque guarda produto => quantidade.
 * 1. Com foreach, exiba uma linha por produto:
 *    - quantidade 0        → "Caneta: ESGOTADO"
 *    - quantidade menor que 5 → "Lápis: 3 unidades - repor"
 *    - senão               → "Caderno: 12 unidades"
 * 2. Some o total de unidades e conte quantos produtos estão esgotados
 *    ou precisam de reposição.
 *
 * Saída esperada:
 *   Caderno: 12 unidades
 *   Caneta: ESGOTADO
 *   Lápis: 3 unidades - repor
 *   Borracha: 25 unidades
 *   Régua: 4 unidades - repor
 *   Total em estoque: 44 unidades
 *   Produtos para repor: 3
 *
 * Restrições:
 * - Use for e foreach (sem do-while, switch e break). Sem max(), min(), array_sum() ou outras funções prontas de array (count() pode).
 */

$estoque = [
    'Caderno'  => 12,
    'Caneta'   => 0,
    'Lápis'    => 3,
    'Borracha' => 25,
    'Régua'    => 4
];

$totalEstoque =0;
$produtosRepor = 0;
// Escreva seu código abaixo:
foreach ($estoque as $key => $value) {
    if ($value <= 0) {
        $status = "ESGOTADO";
        $produtosRepor ++;
    } else if ($value < 5) {
        $status = "$value unidades -  REPOR";
        $produtosRepor ++;
    } else {
        $status = "$value unidades";
    }
    $totalEstoque += $value;
    echo "$key: $status\n";
}
echo "Total em estoque: $totalEstoque unidades\n";
echo "Total para repor: $produtosRepor unidades \n";
