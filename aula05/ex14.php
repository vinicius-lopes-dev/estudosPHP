<?php
/*
 * Exercício 14 — O Pedido da Lanchonete
 * Nível 3 — Intermediário
 *
 * Enunciado:
 * Dois arrays associativos: o cardápio (item => preço) e o pedido
 * (item => quantidade).
 * 1. Com foreach ($pedido as $item => $quantidade), busque o preço no
 *    cardápio ($cardapio[$item]) e exiba cada linha:
 *    "2x Coxinha (R$ 7 cada) = R$ 14"
 * 2. Some o total do pedido e a quantidade de itens.
 * 3. A entrega custa R$ 5, mas é grátis a partir de R$ 40. Use um ternário
 *    para definir $entrega e exiba o total final.
 *
 * Saída esperada:
 *   2x Coxinha (R$ 7 cada) = R$ 14
 *   3x Suco (R$ 6 cada) = R$ 18
 *   1x Bolo (R$ 5 cada) = R$ 5
 *   Itens: 6 | Subtotal: R$ 37
 *   Entrega: R$ 5
 *   Total: R$ 42
 *
 * Restrições:
 * - Use for e foreach (sem do-while, switch e break). Sem max(), min(), array_sum() ou outras funções prontas de array (count() pode).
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

// Escreva seu código abaixo:
$valorTotalPedido = 0;
$totalItens = 0;

foreach ($pedido as $key => $value) {
    $quantidadeItens = $value;
    $valorItem = $cardapio[$key];
    $valorTotalItens = $valorItem * $quantidadeItens;
    $valorTotalPedido += $valorTotalItens;
    $totalItens += $value;
    echo $quantidadeItens . "x " . $key . "(R$ " . $valorItem . " cada) = R$ " . $valorTotalItens . "\n";

}

$frete = ($valorTotalPedido >= 40) ? 0 : 5;
$valorTotal = $valorTotalPedido + $frete;

echo "Itens: " . $totalItens . " | Subtotal: R$" .  $valorTotalPedido . "\n";
echo "Entrega: R$" . $frete . "\n";
echo "Total: R$ " . $valorTotal . "\n";



/*   2x Coxinha (R$ 7 cada) = R$ 14
 *   3x Suco (R$ 6 cada) = R$ 18
 *   1x Bolo (R$ 5 cada) = R$ 5
 *   Itens: 6 | Subtotal: R$ 37
 *   Entrega: R$ 5
 *   Total: R$ 42
 */
