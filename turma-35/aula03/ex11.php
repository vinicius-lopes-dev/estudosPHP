<?php
/*
 * Exercício 11 — O Que Cabe no Meu Orçamento?
 * Nível 3 — Intermediário
 *
 * Enunciado:
 * A partir do array $produtos abaixo:
 * 1. Use readline() para perguntar quanto dinheiro o usuário tem.
 * 2. Para cada produto, use um if/else para exibir:
 *    - "Você pode comprar o celular (R$ 800)"  se o orçamento for suficiente;
 *    - "Falta R$ X para comprar o celular"      caso contrário
 *      (calcule quanto falta: preço - orçamento).
 * 3. No final, verifique se o orçamento é suficiente para comprar os TRÊS
 *    produtos juntos e exiba uma mensagem.
 *
 * Restrições:
 * - Use apenas PHP básico (acesso direto pelas chaves, if/else, sem laços).
 */

$produtos = [
    'celular'  => 800,
    'notebook' => 1600,
    'mouse'    => 200
];

// Escreva seu código abaixo:
$dinheiro = (float) trim(readline("Digite o valor que vocês tem: R$\n"));

$valorTotalItens = $produtos['celular'] + $produtos['notebook'] + $produtos['mouse'];


if ($valorTotalItens > $dinheiro) {
    echo "Seu dinheiro não é suficiente para comprar todos os itens.\n\n";
    if ($dinheiro >= $produtos['celular']) {
        echo "Você pode comprar o celular: R$ {$produtos['celular']}\n";
    } else {
        $faltam = $dinheiro - $produtos['celular'];
        echo "Faltam R$ $faltam para comprar o celular\n";
    }

    if ($dinheiro >= $produtos['notebook']) {
        echo "Você pode comprar o notebook: R$ {$produtos['notebook']}\n";
    } else {
        $faltam = $dinheiro - $produtos['notebook'];
        echo "Faltam R$ $faltam para comprar o notebook\n";
    }

    if ($dinheiro >= $produtos['mouse']) {
        echo "Você pode comprar o mouse: R$ {$produtos['mouse']}\n";
    } else {
        $faltam = $dinheiro - $produtos['mouse'];
        echo "Faltam R$ $faltam para comprar o mouse\n";
    }
} else if ($valorTotalItens <= $dinheiro) {
    echo "Você pode comprar todos os itens!\n";
}
