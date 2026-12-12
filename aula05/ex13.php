<?php
/*
 * Exercício 13 — Cadastro pelo Terminal
 * Nível 3 — Intermediário
 *
 * Enunciado:
 * Agora é o usuário que monta o array de CPFs do ex09.
 * 1. Crie $pessoas = [] (array vazio).
 * 2. Com for (3 voltas), pergunte com readline() e trim():
 *    - "Nome da pessoa 1: "
 *    - "CPF de <nome>: "
 *    e guarde no array usando o nome como chave: $pessoas[$nome] = $cpf;
 * 3. Depois do for, com foreach, exiba "<nome> possui o CPF <cpf>".
 * 4. No fim, exiba quantas pessoas foram cadastradas (count).
 *
 * Exemplo (digitando Ana, 111, Bia, 222, Caio, 333):
 *   Nome da pessoa 1: Ana
 *   CPF de Ana: 111
 *   ...
 *   Ana possui o CPF 111
 *   Bia possui o CPF 222
 *   Caio possui o CPF 333
 *   3 pessoas cadastradas
 *
 * Restrições:
 * - Use for e foreach (sem do-while, switch e break).
 */

// Escreva seu código abaixo:

$pessoas = [];
$totalPessoas = 0;

for ($i = 0; $i < 3; $i++) {
    $nome = trim(readline("Nome da pessoa " . ($i + 1) . ": "));
    $cpf = trim(readline("CPF da pessoa " . ($i + 1) . ": "));
    $pessoas[$nome] = $cpf;
}

foreach ($pessoas as $nome => $cpf) {
    echo $nome . " possui o CPF " . $cpf . "\n";
}
echo "Total pessoas: " . count($pessoas);
