<?php
/*
 * Gabarito — Exercício 16: Caixa Eletrônico
 * Nível 4 — Desafio
 */

$conta = [
    'titular'       => 'Thiago',
    'saldo'         => 350.00,
    'limite_diario' => 500.00
];

$titular = $conta['titular'];
echo "Olá, $titular!\n";

$saque = readline("Valor do saque: R$ ");

$limite = $conta['limite_diario'];
$saldo  = $conta['saldo'];

if ($saque <= 0) {
    echo "Valor inválido\n";
} else if ($saque > $limite) {
    echo "Valor acima do limite diário de R$ $limite\n";
} else if ($saque > $saldo) {
    echo "Saldo insuficiente. Seu saldo é R$ $saldo\n";
} else {
    $conta['saldo'] = $saldo - $saque;
    $novoSaldo = $conta['saldo'];
    echo "Saque de R$ $saque realizado. Novo saldo: R$ $novoSaldo\n";
}

if ($conta['saldo'] < 100) {
    echo "Atenção: saldo baixo!\n";
}
