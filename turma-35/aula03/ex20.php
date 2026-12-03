<?php
/*
 * Exercício 20 — Análise de Empréstimo Bancário
 * Nível 4 — Desafio
 *
 * Enunciado:
 * O banco só aprova um empréstimo se TODAS as regras abaixo forem atendidas:
 *    a) o cliente tem entre 18 e 70 anos (inclusive);
 *    b) o cliente NÃO tem restrição no nome (use !$cliente['nome_sujo']);
 *    c) a parcela mensal não passa de 30% da renda mensal.
 *
 * A partir do array $cliente abaixo:
 * 1. Use readline() para pedir o valor do empréstimo e a quantidade de parcelas.
 * 2. Calcule o valor total com juros de 10% (valor * 1.10) e o valor da
 *    parcela (total / parcelas).
 * 3. Calcule o limite da parcela (30% da renda).
 * 4. Crie uma variável booleana para cada regra ($idadeOk, $nomeOk, $parcelaOk)
 *    e exiba, com if/else, uma linha de "OK" ou "REPROVADO" para cada regra,
 *    explicando o motivo.
 * 5. Combine as três regras com && em $aprovado e exiba o resultado final:
 *    - "Empréstimo APROVADO: 12x de R$ X"
 *    - "Empréstimo NEGADO"
 * 6. Teste com valores diferentes (ex.: 6000 em 12x, e 20000 em 10x).
 *
 * Restrições:
 * - Use apenas PHP básico (if/else, &&, ||, !, sem laços).
 */

$cliente = [
    'nome'       => 'Leo Motta',
    'idade'      => 34,
    'renda'      => 3000.00,
    'nome_sujo'  => false
];

// Escreva seu código abaixo:
$valorEmprestimo = (float) trim(readline("Digite o valor do emprestimo: "));
$quantidadeParcelas = (int) trim(readline("Quantidade de parcelas desejadas: \n"));

if ($valorEmprestimo <= 0 || $quantidadeParcelas <= 0) {
    echo "Valor do empréstimo e quantidade de parcelas devem ser maiores que zero.\n";
    exit;
}

$valorTotal = $valorEmprestimo * 1.1;
$valorParcelas = $valorTotal / $quantidadeParcelas;

$idadeOk = $cliente["idade"] >= 18 && $cliente["idade"] < 70;
$nomeOk = !$cliente["nome_sujo"] == true;
$parcelaOk = $valorParcelas <= ($cliente["renda"] * 0.3);

var_dump($parcelaOk);

$aprovadoOk = $idadeOk && $parcelaOk && $nomeOk;

if ($aprovadoOk) {
    echo "Emprestimo APROVADO: $quantidadeParcelas X de R$ $valorParcelas | TOTAL: R$ $valorTotal \n";
} else {
    if ($idadeOk) {
        echo "IDADE OK\n";
    } else {
        echo "IDADE REPROVADA\n";
    }
    if ($nomeOk) {
        echo "NOME OK\n";
    } else {
        echo "NOME REPROVADO\n";
    }
    if ($parcelaOk) {
        echo "PARCELA OK\n";
    } else {
        echo "PARCELA REPROVADO\n";
    }
}
