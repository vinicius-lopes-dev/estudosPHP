<?php
/*
 * Gabarito — Exercício 16: Caixa Eletrônico com Vários Saques
 * Nível 4 — Desafio
 */

$saldo = 500;
$saques = [100, 250, 300, 50];
$negados = 0;
$i = 0;

while ($i < count($saques)) {
    $valor = $saques[$i];
    if ($valor <= $saldo) {
        $saldo -= $valor;
        echo "Saque de R$ $valor aprovado. Saldo: R$ $saldo\n";
    } else {
        echo "Saque de R$ $valor negado: saldo insuficiente\n";
        $negados++;
    }
    $i++;
}

$palavra = $negados == 1 ? 'saque negado' : 'saques negados';
echo "Saldo final: R$ $saldo ($negados $palavra)\n";
