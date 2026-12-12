<?php
/*
 * Gabarito — Exercício 14: O Pedido da Lanchonete
 * Nível 3 — Intermediário
 */

$cardapio = [
    'Coxinha' => 7,
    'Pastel'  => 9,
    'Suco'    => 6,
    'Bolo'    => 5
];

$pedido = [
    'Coxinha' => 2,
    'Suco'    => 3,
    'Bolo'    => 1
];

$subtotal = 0;
$itens = 0;

foreach ($pedido as $item => $quantidade) {
    $preco = $cardapio[$item];
    $valor = $preco * $quantidade;
    echo $quantidade . "x $item (R$ $preco cada) = R$ $valor\n";
    $subtotal += $valor;
    $itens += $quantidade;
}

$entrega = $subtotal >= 40 ? 0 : 5;
$total = $subtotal + $entrega;

echo "Itens: $itens | Subtotal: R$ $subtotal\n";
echo "Entrega: R$ $entrega\n";
echo "Total: R$ $total\n";
