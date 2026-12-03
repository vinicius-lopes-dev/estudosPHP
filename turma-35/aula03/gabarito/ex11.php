<?php
/*
 * Gabarito — Exercício 11: O Que Cabe no Meu Orçamento?
 * Nível 3 — Intermediário
 */

$produtos = [
    'celular'  => 800,
    'notebook' => 1600,
    'mouse'    => 200
];

$orcamento = readline("Quanto você tem para gastar? R$ ");

$precoCelular  = $produtos['celular'];
$precoNotebook = $produtos['notebook'];
$precoMouse    = $produtos['mouse'];

if ($orcamento >= $precoCelular) {
    echo "Você pode comprar o celular (R$ $precoCelular)\n";
} else {
    $falta = $precoCelular - $orcamento;
    echo "Falta R$ $falta para comprar o celular\n";
}

if ($orcamento >= $precoNotebook) {
    echo "Você pode comprar o notebook (R$ $precoNotebook)\n";
} else {
    $falta = $precoNotebook - $orcamento;
    echo "Falta R$ $falta para comprar o notebook\n";
}

if ($orcamento >= $precoMouse) {
    echo "Você pode comprar o mouse (R$ $precoMouse)\n";
} else {
    $falta = $precoMouse - $orcamento;
    echo "Falta R$ $falta para comprar o mouse\n";
}

$totalTudo = $precoCelular + $precoNotebook + $precoMouse;

if ($orcamento >= $totalTudo) {
    echo "Dá para levar os três produtos (R$ $totalTudo)!\n";
} else {
    echo "Não dá para levar os três produtos juntos (R$ $totalTudo)\n";
}
