<?php
/*
 * Gabarito — Exercício 13: Cadastro pelo Terminal
 * Nível 3 — Intermediário
 */

$pessoas = [];

for ($i = 1; $i <= 3; $i++) {
    $nome = trim(readline("Nome da pessoa $i: "));
    $cpf = trim(readline("CPF de $nome: "));
    $pessoas[$nome] = $cpf;
}

foreach ($pessoas as $nome => $cpf) {
    echo "$nome possui o CPF $cpf\n";
}

$total = count($pessoas);
echo "$total pessoas cadastradas\n";
