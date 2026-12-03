<?php
/*
 * Gabarito — Exercício 19: Ano Bissexto
 * Nível 4 — Desafio
 */

$ano = readline("Digite um ano: ");

$divisivelPor4   = $ano % 4 == 0;
$divisivelPor100 = $ano % 100 == 0;
$divisivelPor400 = $ano % 400 == 0;

$bissexto = ($divisivelPor4 && !$divisivelPor100) || $divisivelPor400;

var_dump($bissexto);

if ($bissexto) {
    echo "$ano é bissexto (fevereiro tem 29 dias)\n";
} else {
    echo "$ano não é bissexto (fevereiro tem 28 dias)\n";
}
