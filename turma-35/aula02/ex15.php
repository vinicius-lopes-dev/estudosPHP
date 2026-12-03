<?php
/*
 * Exercício 15 — Cardápio por Categorias e Montagem de Combo
 * Nível 3 — Intermediário
 *
 * Enunciado:
 * Usando o array $cardapio abaixo:
 * 1. Monte um novo array associativo $combo escolhendo diretamente do $cardapio:
 *    - 'lanche'    => segundo lanche da lista ('X-Bacon')
 *    - 'bebida'    => primeira bebida da lista ('Suco Natural')
 *    - 'sobremesa' => segunda sobremesa da lista ('Brownie')
 * 2. Calcule o valor bruto somando os preços dos 3 itens escolhidos.
 * 3. Calcule o valor final do combo com 10% de desconto (multiplicando por 0.90).
 * 4. Adicione as chaves 'valor_bruto' e 'valor_com_desconto' em $combo e exiba o resumo.
 *
 * Restrições:
 * - Use apenas PHP básico (sem laços e sem condicionais).
 */

$cardapio = [
    'lanches' => [
        ['nome' => 'Hambúrguer Simples', 'preco' => 18.00],
        ['nome' => 'X-Bacon',            'preco' => 25.00]
    ],
    'bebidas' => [
        ['nome' => 'Suco Natural', 'preco' => 8.00],
        ['nome' => 'Refrigerante', 'preco' => 6.00]
    ],
    'sobremesas' => [
        ['nome' => 'Pudim',   'preco' => 10.00],
        ['nome' => 'Brownie', 'preco' => 12.00]
    ]
];

// Escreva seu código abaixo:
$combo = [
    'lanche' => $cardapio['lanches'][1],
    'bebida' => $cardapio['bebidas'][0],
    'sobremesa' => $cardapio['sobremesas'][1]
];

$combo['valorBruto'] = $combo['lanche']['preco'] + $combo['bebida']['preco'] + $combo['sobremesa']['preco'];
$combo['valorDesconto'] = $combo['valorBruto'] * 0.9;
echo "------------------\n";
echo "RESUMO DO PEDIDO\n";
echo "------------------\n";
echo "ITEM      | PRECO\n";
echo "LANCHE\n" . '   '. $combo['lanche']['nome'] .' R$'. $combo['lanche']['preco'] ."\n";
echo "BEBIDA\n" . '   '. $combo['bebida']['nome'] .' R$'. $combo['bebida']['preco'] ."\n";
echo "SOBREMESA\n" . '   '. $combo['sobremesa']['nome'] .' R$'. $combo['sobremesa']['preco'] ."\n";
echo "TOTAL: R$" . $combo['valorBruto'] . "\n" . "TOTAL COM DESCONTO DE 10% R$ " . $combo['valorDesconto'];