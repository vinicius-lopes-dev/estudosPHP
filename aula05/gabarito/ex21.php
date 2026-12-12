<?php
/*
 * Gabarito — Exercício 21: O Fechamento do Caixa (Desafio Final)
 * Nível 4 — Desafio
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

// c) Primeiro, todos os itens do cardápio começam com zero
$quantidadePorItem = [];
$faturamentoPorItem = [];
foreach ($cardapio as $item => $preco) {
    $quantidadePorItem[$item] = 0;
    $faturamentoPorItem[$item] = 0;
}

// a) Cada venda (e já acumula para b e c)
$totalDia = 0;
foreach ($vendas as $indice => $venda) {
    $item = $venda['item'];
    $quantidade = $venda['quantidade'];
    $pagamento = $venda['pagamento'];
    $valor = $cardapio[$item] * $quantidade;
    $numero = $indice + 1;

    echo "Venda $numero: " . $quantidade . "x $item = R$ $valor ($pagamento)\n";

    $porPagamento[$pagamento] += $valor;
    $quantidadePorItem[$item] += $quantidade;
    $faturamentoPorItem[$item] += $valor;
    $totalDia += $valor;
}

// b) Por forma de pagamento
echo "\nPor forma de pagamento:\n";
foreach ($porPagamento as $pagamento => $valor) {
    echo "$pagamento: R$ $valor\n";
}
echo "Total do dia: R$ $totalDia\n";

// c) Por item, na ordem do cardápio
echo "\nPor item:\n";
foreach ($cardapio as $item => $preco) {
    echo "$item: $quantidadePorItem[$item] vendidos, R$ $faturamentoPorItem[$item]\n";
}

// d) Mais vendido e mais faturou
$maisVendido = '';
$maiorQuantidade = 0;
$maisFaturou = '';
$maiorFaturamento = 0;
foreach ($cardapio as $item => $preco) {
    if ($quantidadePorItem[$item] > $maiorQuantidade) {
        $maiorQuantidade = $quantidadePorItem[$item];
        $maisVendido = $item;
    }
    if ($faturamentoPorItem[$item] > $maiorFaturamento) {
        $maiorFaturamento = $faturamentoPorItem[$item];
        $maisFaturou = $item;
    }
}
echo "\nMais vendido: $maisVendido ($maiorQuantidade unidades)\n";
echo "Mais faturou: $maisFaturou (R$ $maiorFaturamento)\n";

// e) Itens sem venda
foreach ($quantidadePorItem as $item => $quantidade) {
    if ($quantidade == 0) {
        echo "Não vendeu nada: $item\n";
    }
}

// f) A meta
$meta = 150;
$faltam = $meta - $totalDia;
$mensagem = $totalDia >= $meta ? "Meta atingida!" : "Meta não atingida: faltaram R$ $faltam";
echo "$mensagem\n";
