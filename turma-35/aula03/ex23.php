<?php
/*
 * Exercício 23 — Reescrevendo if/else com Ternário
 * Bônus — Operador Ternário (Básico)
 *
 * Enunciado:
 * O código abaixo funciona, mas está longo. Reescreva os TRÊS blocos if/else
 * usando o operador ternário, mantendo exatamente o mesmo resultado.
 *
 * Dica: o ternário serve muito bem quando o if/else só escolhe um VALOR
 * para guardar em uma variável.
 *
 * Restrições:
 * - Use o operador ternário (sem if/else e sem laços).
 */

$totalCompra = 180;
$clienteVip  = false;
$nota        = 10;

/* --- Código original (reescreva abaixo) ---

if ($totalCompra >= 300 || $clienteVip) {
    $frete = 0;
} else {
    $frete = 25;
}
    */
$frete = $totalCompra >= 300 || $clienteVip ? 0 : 25;
/*
if ($nota >= 7) {
    $situacao = 'Aprovado';
} else {
    $situacao = 'Reprovado';
}
    */
$situacao = $nota >= 7 ?"Aprovado":"Reprovado";
/*
if ($clienteVip) {
    $saudacao = 'Bem-vindo de volta, cliente VIP!';
} else {
    $saudacao = 'Bem-vindo!';
}
    */
$saudacao = $clienteVip ?"Bem-vindo de volta, cliente VIP!":"Bem-vindo!";

echo "$saudacao\n";
echo "Frete: R$ $frete\n";
echo "Situação do aluno: $situacao\n";

// Escreva seu código abaixo:
