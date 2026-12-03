<?php
/*
 * Exercício 12 — Comparando Pessoas do Cadastro
 * Nível 3 — Intermediário
 *
 * Enunciado:
 * A partir do array multidimensional $pessoas abaixo:
 * 1. Guarde em variáveis o nome completo (nome + sobrenome) de cada pessoa.
 * 2. Usando if / else if / else, descubra quem é a pessoa MAIS VELHA
 *    (ou se as duas têm a mesma idade) e exiba o resultado.
 * 3. Usando if/else, descubra quem é a pessoa MAIS ALTA e exiba
 *    a diferença de altura entre as duas.
 * 4. Usando if, exiba "Wagner Moura tem dois números cadastrados"
 *    caso a pessoa '342' possua 2 números (use count()).
 *
 * Restrições:
 * - Use apenas PHP básico (acesso direto pelas chaves, if/else, sem laços).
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

// Escreva seu código abaixo:

$pessoa1 = $pessoas['342']['nome'] . ' ' . $pessoas['342']['sobrenome'];
$pessoa2 = $pessoas['123']['nome'] . ' ' . $pessoas['123']['sobrenome'];

if ($pessoas['342']['idade'] > $pessoas['123']['idade']) {
    echo "$pessoa1 é mais velho que $pessoa2\n";
} else if ($pessoas['342']['idade'] < $pessoas['123']['idade']) {
    echo "$pessoa2 é mais velho que $pessoa1\n";
} else {
    echo "$pessoa1 tem a mesma idade de $pessoa2\n";
}

if ($pessoas['342']['altura'] >  $pessoas['123']['altura']) {
    echo "$pessoa1 é mais alto que $pessoa2\n";
} else if ($pessoas['342']['altura'] <  $pessoas['123']['altura']) {
    echo "$pessoa2 é mais alto que $pessoa1\n";
} else {
    echo "$pessoa1 tem a mesma altura da $pessoa2\n";
}

if (count($pessoas['342']['numeros']) > 1) {
    echo $pessoa1 . ' tem ' . count($pessoas['342']['numeros']) . ' números cadastrados.' . "\n";
}
if (count($pessoas['123']['numeros']) > 1) {
    echo $pessoa2 . ' tem ' . count($pessoas['123']['numeros']) . ' números cadastrados.' . "\n";
}
