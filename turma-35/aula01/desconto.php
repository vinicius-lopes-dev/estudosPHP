<?php

function desconto($preco, $percentual){
    $valor = ($preco * $percentual) / 100;
    $valorDesconto = $preco - $valor;
    return "O valor R$ $preco com desconto de $percentual % é: \nR$ $valorDesconto";
}

$preco = readline("Digite o preço do produto: ");
$percentual = readline("\nDigite o percentual de desconto: ");
echo desconto($preco, $percentual);