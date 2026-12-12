<?php
/*
 * Gabarito — Exercício 09: Quem Tem Qual CPF?
 * Nível 2 — Básico
 */

$pessoas = [
    'Marina' => '482',
    'Otávio' => '915',
    'Luana'  => '307'
];

echo "CPF da Luana: " . $pessoas['Luana'] . "\n";

foreach ($pessoas as $nome => $cpf) {
    echo "$nome possui o CPF $cpf\n";
}
