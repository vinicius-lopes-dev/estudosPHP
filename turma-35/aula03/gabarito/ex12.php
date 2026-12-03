<?php
/*
 * Gabarito — Exercício 12: Comparando Pessoas do Cadastro
 * Nível 3 — Intermediário
 */

$pessoas = [
    '342' => [
        'nome'      => 'Wagner',
        'sobrenome' => 'Moura',
        'idade'     => 44,
        'altura'    => 1.74,
        'numeros'   => ['75999999991', '75999999990']
    ],
    '123' => [
        'nome'      => 'Leo',
        'sobrenome' => 'Motta',
        'idade'     => 34,
        'altura'    => 1.84,
        'numeros'   => ['75999999999']
    ]
];

$wagner = $pessoas['342'];
$leo    = $pessoas['123'];

$nomeWagner = $wagner['nome'] . ' ' . $wagner['sobrenome'];
$nomeLeo    = $leo['nome'] . ' ' . $leo['sobrenome'];

if ($wagner['idade'] > $leo['idade']) {
    echo "$nomeWagner é a pessoa mais velha\n";
} else if ($leo['idade'] > $wagner['idade']) {
    echo "$nomeLeo é a pessoa mais velha\n";
} else {
    echo "Os dois têm a mesma idade\n";
}

if ($wagner['altura'] > $leo['altura']) {
    $diferenca = $wagner['altura'] - $leo['altura'];
    echo "$nomeWagner é mais alto, com $diferenca m de diferença\n";
} else {
    $diferenca = $leo['altura'] - $wagner['altura'];
    echo "$nomeLeo é mais alto, com $diferenca m de diferença\n";
}

if (count($wagner['numeros']) == 2) {
    echo "$nomeWagner tem dois números cadastrados\n";
}
