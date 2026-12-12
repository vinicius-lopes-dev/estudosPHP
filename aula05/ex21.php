<?php
/*
 * Exercício 21 — O Fechamento do Caixa (Desafio Final)
 * Nível 4 — Desafio
 *
 * Enunciado:
 * Fim do dia na lanchonete. O cardápio guarda item => preço, e cada venda
 * é um array associativo com o item, a quantidade e a forma de pagamento.
 *
 * a) Com foreach ($vendas as $indice => $venda), exiba cada venda:
 *    "Venda 1: 3x Pastel = R$ 27 (pix)"
 * b) Some o valor das vendas por forma de pagamento no array $porPagamento
 *    ($porPagamento[$pagamento] += $valor;) e, com outro foreach, exiba
 *    "pix: R$ 69". Depois exiba o total do dia.
 * c) Para cada item do cardápio, quantas unidades venderam e quanto
 *    faturaram. Monte os arrays $quantidadePorItem e $faturamentoPorItem:
 *    - primeiro, com um foreach no $cardapio, crie todos com zero
 *      ($quantidadePorItem[$item] = 0;);
 *    - depois, some dentro do foreach das vendas.
 *    Exiba "Pastel: 5 vendidos, R$ 45" para cada item, na ordem do cardápio.
 * d) Descubra o item MAIS VENDIDO (em unidades) e o que MAIS FATUROU (em
 *    reais), sem max(). Repare: não são o mesmo!
 * e) Exiba os itens que não venderam nenhuma unidade.
 * f) A meta do dia é R$ 150. Com um ternário, exiba "Meta atingida!" ou
 *    "Meta não atingida: faltaram R$ X".
 *
 * Saída esperada:
 *   Venda 1: 3x Pastel = R$ 27 (pix)
 *   Venda 2: 2x Caldo de cana = R$ 12 (dinheiro)
 *   Venda 3: 4x Coxinha = R$ 28 (cartão)
 *   Venda 4: 2x Pastel = R$ 18 (dinheiro)
 *   Venda 5: 6x Pão de queijo = R$ 24 (pix)
 *   Venda 6: 3x Caldo de cana = R$ 18 (pix)
 *   Venda 7: 1x Coxinha = R$ 7 (cartão)
 *
 *   Por forma de pagamento:
 *   pix: R$ 69
 *   dinheiro: R$ 30
 *   cartão: R$ 35
 *   Total do dia: R$ 134
 *
 *   Por item:
 *   Pastel: 5 vendidos, R$ 45
 *   Coxinha: 5 vendidos, R$ 35
 *   Caldo de cana: 5 vendidos, R$ 30
 *   Pão de queijo: 6 vendidos, R$ 24
 *   Bolo: 0 vendidos, R$ 0
 *
 *   Mais vendido: Pão de queijo (6 unidades)
 *   Mais faturou: Pastel (R$ 45)
 *   Não vendeu nada: Bolo
 *   Meta não atingida: faltaram R$ 16
 *
 * Dicas:
 * - Dentro do foreach das vendas, guarde cada informação numa variável
 *   ($item = $venda['item'];) antes de calcular.
 * - O preço não está na venda: busque no cardápio ($cardapio[$item]).
 * - Teste mudando os dados: com uma venda a mais de R$ 16 ou mais, a frase
 *   da meta tem que mudar sozinha.
 *
 * Restrições:
 * - Use for e foreach (sem do-while, switch e break). Sem max(), min(), array_sum() ou outras funções prontas de array (count() pode).
 */

$cardapio = [
    'Pastel'        => 9,
    'Coxinha'       => 7,
    'Caldo de cana' => 6,
    'Pão de queijo' => 4,
    'Bolo'          => 5
];

$vendas = [
    ['item' => 'Pastel',        'quantidade' => 3, 'pagamento' => 'pix'],
    ['item' => 'Caldo de cana', 'quantidade' => 2, 'pagamento' => 'dinheiro'],
    ['item' => 'Coxinha',       'quantidade' => 4, 'pagamento' => 'cartão'],
    ['item' => 'Pastel',        'quantidade' => 2, 'pagamento' => 'dinheiro'],
    ['item' => 'Pão de queijo', 'quantidade' => 6, 'pagamento' => 'pix'],
    ['item' => 'Caldo de cana', 'quantidade' => 3, 'pagamento' => 'pix'],
    ['item' => 'Coxinha',       'quantidade' => 1, 'pagamento' => 'cartão']
];

$porPagamento = ['pix' => 0, 'dinheiro' => 0, 'cartão' => 0];

// Escreva seu código abaixo:


foreach ($vendas as $chave => $valor) {
    //
    foreach ($valor as $itens => $item) {
    echo "";
}
}
