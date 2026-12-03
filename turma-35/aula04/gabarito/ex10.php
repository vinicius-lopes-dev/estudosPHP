<?php
/*
 * Gabarito — Exercício 10: Percorrendo a Lista de Compras
 * Nível 2 — Básico
 */

$compras = ['Arroz', 'Feijão', 'Café', 'Leite'];
$i = 0;

while ($i < count($compras)) {
    $numero = $i + 1;
    echo "$numero. $compras[$i]\n";
    $i++;
}

$total = count($compras);
echo "Total: $total itens\n";
