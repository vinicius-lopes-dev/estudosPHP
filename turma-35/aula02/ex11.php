<?php
/*
 * Exercício 11 — Carrinho de Compras (Cálculo de Subtotais e Total)
 * Nível 3 — Intermediário
 *
 * Enunciado:
 * 1. Crie um array multidimensional $carrinho contendo 3 itens. Cada item deve
 *    ser um array associativo com as chaves 'produto', 'preco' e 'quantidade':
 *    - Item 0: 'Caderno', preco 12.50, quantidade 2
 *    - Item 1: 'Caneta',  preco 8.00,  quantidade 3
 *    - Item 2: 'Mochila', preco 15.25, quantidade 4
 * 2. Calcule o subtotal de cada item (preco * quantidade) acessando os índices
 *    e chaves de $carrinho.
 * 3. Calcule o valor total da compra somando os 3 subtotais.
 * 4. Exiba o nome e o subtotal de cada item, além do total geral.
 *
 * Restrições:
 * - Use apenas PHP básico (sem laços e sem condicionais).
 */

// Escreva seu código abaixo:
$carrinho = [
    [
        "produto" => "Caderno",
        "preco" => 12.5,
        "itens" => 2
    ],
    [
        "produto" => "Caneta",
        "preco" => 8,
        "itens" => 3
    ],
    [
        "produto" => "Mochila",
        "preco" => 15.25,
        "itens" => 4
    ]
];

$subtotal0 = ($carrinho[0]['preco'] * $carrinho[0]['itens']);
$subtotal1 = ($carrinho[1]['preco'] * $carrinho[1]['itens']);
$subtotal2 = ($carrinho[2]['preco'] * $carrinho[2]['itens']);
$valorTotal = $subtotal0 + $subtotal1 + $subtotal2;
echo "PRODUTOS | QTD   | SUBTOTAL\n";
echo $carrinho[0]['produto'] . '  |  ' .$carrinho[0]['itens']. '    | R$' . $subtotal0 . "\n";
echo $carrinho[1]['produto'] . '   |  ' .$carrinho[1]['itens']. '    | R$' . $subtotal1 . "\n";
echo $carrinho[2]['produto'] . '  |  ' .$carrinho[2]['itens']. '    | R$' . $subtotal2 . "\n";
echo "___________________________\n";
echo '           TOTAL | R$ ' . $valorTotal . "\n";
echo "___________________________\n";