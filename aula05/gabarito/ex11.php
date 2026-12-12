<?php
/*
 * Gabarito — Exercício 11: O Estoque da Papelaria
 * Nível 3 — Intermediário
 */

$estoque = [
    'Caderno'  => 12,
    'Caneta'   => 0,
    'Lápis'    => 3,
    'Borracha' => 25,
    'Régua'    => 4
];

$total = 0;
$paraRepor = 0;

foreach ($estoque as $produto => $quantidade) {
    if ($quantidade == 0) {
        echo "$produto: ESGOTADO\n";
        $paraRepor++;
    } else if ($quantidade < 5) {
        echo "$produto: $quantidade unidades - repor\n";
        $paraRepor++;
    } else {
        echo "$produto: $quantidade unidades\n";
    }
    $total += $quantidade;
}

echo "Total em estoque: $total unidades\n";
echo "Produtos para repor: $paraRepor\n";
