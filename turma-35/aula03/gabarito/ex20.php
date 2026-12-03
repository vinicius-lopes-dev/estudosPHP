<?php
/*
 * Gabarito — Exercício 20: Análise de Empréstimo Bancário
 * Nível 4 — Desafio
 */

$cliente = [
    'nome'       => 'Leo Motta',
    'idade'      => 34,
    'renda'      => 3000.00,
    'nome_sujo'  => false
];

$nome  = $cliente['nome'];
$idade = $cliente['idade'];
$renda = $cliente['renda'];

echo "=== Análise de crédito: $nome ===\n";

$valor    = readline("Valor do empréstimo: R$ ");
$parcelas = readline("Quantidade de parcelas: ");

$totalComJuros  = $valor * 1.10;
$valorParcela   = $totalComJuros / $parcelas;
$limiteParcela  = $renda * 30 / 100;

$idadeOk   = $idade >= 18 && $idade <= 70;
$nomeOk    = !$cliente['nome_sujo'];
$parcelaOk = $valorParcela <= $limiteParcela;

if ($idadeOk) {
    echo "Idade: OK ($idade anos)\n";
} else {
    echo "Idade: REPROVADO ($idade anos, permitido de 18 a 70)\n";
}

if ($nomeOk) {
    echo "Restrição no nome: OK (nome limpo)\n";
} else {
    echo "Restrição no nome: REPROVADO (cliente com nome sujo)\n";
}

if ($parcelaOk) {
    echo "Parcela: OK (R$ $valorParcela cabe no limite de R$ $limiteParcela)\n";
} else {
    echo "Parcela: REPROVADO (R$ $valorParcela passa do limite de R$ $limiteParcela)\n";
}

$aprovado = $idadeOk && $nomeOk && $parcelaOk;

if ($aprovado) {
    echo "Empréstimo APROVADO: " . $parcelas . "x de R$ $valorParcela\n";
} else {
    echo "Empréstimo NEGADO\n";
}
