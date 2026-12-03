<?php
/*
 * Gabarito — Exercício 23: Reescrevendo if/else com Ternário
 * Bônus — Operador Ternário (Básico)
 */

$totalCompra = 180;
$clienteVip  = true;
$nota        = 6;

$frete    = $totalCompra >= 300 || $clienteVip ? 0 : 25;
$situacao = $nota >= 7 ? 'Aprovado' : 'Reprovado';
$saudacao = $clienteVip ? 'Bem-vindo de volta, cliente VIP!' : 'Bem-vindo!';

echo "$saudacao\n";
echo "Frete: R$ $frete\n";
echo "Situação do aluno: $situacao\n";
