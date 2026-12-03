<?php
/*
 * Exercício 24 — Vitrine da Loja com Ternário
 * Bônus — Operador Ternário (Intermediário)
 *
 * Enunciado:
 * A partir do array $produtos abaixo e da variável $clienteVip:
 * 1. Para cada um dos 3 produtos, use ternários para descobrir:
 *    - a disponibilidade: 'Disponível' se o estoque for maior que 0,
 *      ou 'Esgotado' caso contrário;
 *    - o preço final: clientes VIP pagam 10% a menos (preco * 0.9),
 *      os demais pagam o preço normal.
 * 2. Exiba uma linha por produto, por exemplo:
 *       celular - R$ 720 - Disponível
 * 3. Use readline() para perguntar "Você é cliente VIP? (s/n)" e guarde em
 *    $clienteVip o resultado de trim(...) == 's' (isso já é um booleano!).
 *
 * Restrições:
 * - Use o operador ternário (sem if/else e sem laços).
 */

$produtos = [
    'celular'  => ['preco' => 800,  'estoque' => 5],
    'notebook' => ['preco' => 1600, 'estoque' => 0],
    'mouse'    => ['preco' => 200,  'estoque' => 12]
];


$resposta = trim(readline('Você é cliente VIP? (s/n) '));
$vip = ($resposta === 's') || ($resposta === 'S');
$produto1 = $produtos['celular']['estoque'] > 0? "Disponível" : "Esgotado";
$produto2 = $produtos['notebook']['estoque'] > 0? "Disponível" : "Esgotado";
$produto3 = $produtos['mouse']['estoque'] > 0? "Disponível" : "Esgotado";
// Escreva seu código abaixo:

echo $vip 
    ? "Celular - R$" . ($produtos['celular']['preco'] * 0.9) . " $produto1\n"
    : "Celular - R$" . $produtos['celular']['preco'] . " $produto1\n";

echo $vip 
    ? "Notebook - R$" . ($produtos['notebook']['preco'] * 0.9) . " $produto2\n"
    : "Notebook - R$" . $produtos['notebook']['preco'] . " $produto2\n";

echo $vip 
    ? "Mouse - R$" . ($produtos['mouse']['preco'] * 0.9) . " $produto3\n"
    : "Mouse - R$" . $produtos['mouse']['preco'] . " $produto3\n";