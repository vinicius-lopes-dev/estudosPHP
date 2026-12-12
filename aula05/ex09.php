<?php
/*
 * Exercício 09 — Quem Tem Qual CPF?
 * Nível 2 — Básico
 *
 * Enunciado:
 * O exercício que ficou para casa no fim da aula.
 * O array $pessoas é associativo: a chave é o nome e o valor é o CPF
 * (fictício, só 3 dígitos).
 * 1. Exiba o CPF da Luana acessando a chave diretamente: $pessoas['Luana'].
 * 2. Com foreach ($pessoas as $nome => $cpf), exiba
 *    "<nome> possui o CPF <cpf>" para cada pessoa.
 *
 * Saída esperada:
 *   CPF da Luana: 307
 *   Marina possui o CPF 482
 *   Otávio possui o CPF 915
 *   Luana possui o CPF 307
 *
 * Restrições:
 * - Use for e foreach (sem do-while, switch e break).
 */

$pessoas = [
    'Marina' => '482',
    'Otávio' => '915',
    'Luana'  => '307'
];

// Escreva seu código abaixo:
echo "CPF da Luana é: " . $pessoas['Luana']."\n";

foreach($pessoas as $key => $value) {
    echo $key . " possuie o CPF: ".$value."\n";
}