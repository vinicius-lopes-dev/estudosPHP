<?php
/*
 * Gabarito — Exercício 15: Carrinho com Frete Grátis
 * Nível 3 — Intermediário
 */

$carrinho = [
    'cliente'     => 'Fernanda',
    'cliente_vip' => false,
    'itens' => [
        ['produto' => 'Camiseta', 'preco' => 59.90, 'quantidade' => 2],
        ['produto' => 'Boné',     'preco' => 45.00, 'quantidade' => 1],
        ['produto' => 'Meia',     'preco' => 15.00, 'quantidade' => 3]
    ]
];

$subtotal1 = $carrinho['itens'][0]['preco'] * $carrinho['itens'][0]['quantidade'];
$subtotal2 = $carrinho['itens'][1]['preco'] * $carrinho['itens'][1]['quantidade'];
$subtotal3 = $carrinho['itens'][2]['preco'] * $carrinho['itens'][2]['quantidade'];

$totalProdutos = $subtotal1 + $subtotal2 + $subtotal3;

$freteGratis = $totalProdutos >= 300 || $carrinho['cliente_vip'];

if ($freteGratis) {
    $frete = 0;
} else {
    $frete = 25;
}

$totalPagar = $totalProdutos + $frete;
$cliente = $carrinho['cliente'];

echo "Cliente: $cliente\n";
echo "Total dos produtos: R$ $totalProdutos\n";

if ($freteGratis) {
    echo "Frete: GRÁTIS\n";
} else {
    echo "Frete: R$ $frete\n";
}

echo "Total a pagar: R$ $totalPagar\n";

/*
 * Alternativa com operador ternário para o frete (veja o ex23):
 *
 * $frete = $freteGratis ? 0 : 25;
 */
