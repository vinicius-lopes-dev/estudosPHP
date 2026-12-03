<?php
/*
 * Exercício 15 — Carrinho com Frete Grátis
 * Nível 3 — Intermediário
 *
 * Enunciado:
 * A partir do array $carrinho abaixo:
 * 1. Calcule o subtotal de cada item (preco * quantidade) e o total do carrinho.
 * 2. O frete custa R$ 25, mas é GRÁTIS se o total for de R$ 300 ou mais
 *    OU se o cliente for VIP ($carrinho['cliente_vip']).
 * 3. Crie a variável booleana $freteGratis usando ||.
 * 4. Usando if/else, defina o valor de $frete (0 ou 25).
 * 5. Exiba o total dos produtos, o frete e o total a pagar.
 * 6. Teste mudando 'cliente_vip' para true e a quantidade de itens.
 *
 * Restrições:
 * - Use apenas PHP básico (acesso direto pelos índices, if/else, sem laços).
 */

$carrinho = [
    'cliente'     => 'Fernanda',
    'cliente_vip' => true,
    'itens' => [
        ['produto' => 'Camiseta', 'preco' => 59.90, 'quantidade' => 2],
        ['produto' => 'Boné',     'preco' => 45.00, 'quantidade' => 1],
        ['produto' => 'Meia',     'preco' => 15.00, 'quantidade' => 3]
    ]
];

// Escreva seu código abaixo:

$totalCamisa = $carrinho['itens'][0]['quantidade'] * $carrinho['itens'][0]['preco'];
$totalBone = $carrinho['itens'][1]['quantidade'] * $carrinho['itens'][1]['preco'];
$totalMeia = $carrinho['itens'][2]['quantidade'] * $carrinho['itens'][2]['preco'];
$totalCarrinho = $totalCamisa + $totalMeia + $totalBone;

$freteGratis = ($totalCarrinho >= 300) || ($carrinho['cliente_vip'] == true);

if ($freteGratis) {
    $valorFrete = 0;
} else {
    $valorFrete = 25;
}

$totalFinal = $totalCarrinho + $valorFrete;


echo "-- RESUMO DO PEDIDO --\n";
echo "# | ITEM      | QTD | VALOR   | SUBTOTAL\n";
echo "1 | " . $carrinho['itens'][0]['produto'] . "  | " . $carrinho['itens'][0]['quantidade'] . "   | R$ " . $carrinho['itens'][0]['preco'] . " | R$ " . $totalCamisa . "\n";
echo "2 | " . $carrinho['itens'][1]['produto'] . "      | " . $carrinho['itens'][1]['quantidade'] . "   | R$ " . $carrinho['itens'][1]['preco'] . "   | R$ " . $totalBone . "\n";
echo "3 | " . $carrinho['itens'][2]['produto'] . "      | " . $carrinho['itens'][2]['quantidade'] . "   | R$ " . $carrinho['itens'][2]['preco'] . "   | R$ " . $totalMeia . "\n";
echo "--------------------------\n";
echo "Subtotal dos itens: R$ " . $totalCarrinho . "\n";
echo "Frete: R$ " . $valorFrete . "\n";
echo "Total a pagar: R$ " . $totalFinal . "\n";