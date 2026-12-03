<?php
/*
 * Exercício 16 — Caixa Eletrônico com Vários Saques
 * Nível 4 — Desafio
 *
 * Enunciado:
 * Lembra do caixa eletrônico da aula 03? Agora são vários saques seguidos.
 * 1. A conta começa com $saldo = 500.
 * 2. Com while, percorra os pedidos de saque do array $saques.
 * 3. Para cada saque:
 *    - se o valor for menor ou igual ao saldo: desconte e exiba
 *      "Saque de R$ 100 aprovado. Saldo: R$ 400";
 *    - senão: exiba "Saque de R$ 300 negado: saldo insuficiente".
 * 4. No final, exiba o saldo e quantos saques foram negados.
 *
 * Saída esperada:
 *   Saque de R$ 100 aprovado. Saldo: R$ 400
 *   Saque de R$ 250 aprovado. Saldo: R$ 150
 *   Saque de R$ 300 negado: saldo insuficiente
 *   Saque de R$ 50 aprovado. Saldo: R$ 100
 *   Saldo final: R$ 100 (1 saque negado)
 *
 * Restrições:
 * - Use while (sem for, foreach e break).
 */

$saldo = 500;
$saques = [100, 250, 300, 50];

$i = 0;
// Escreva seu código abaixo:

while ($i < count($saques)) {
    if ($saques[$i] <= $saldo) {
        $saldo -= $saques[$i];
        echo "Saque de R$" . $saques[$i] . " aprovado. Saldo: R$" . $saldo . "\n";
    }
    if ($saques[$i] > $saldo) {
        echo "Saque de R$" . $saques[$i] . " negado: Saldo insuficiente\n";
    }

    $i++;
}
