<?php
/*
 * Gabarito — Exercício 02: Revisão: Nota e Conceito
 * Nível 1 — Iniciante
 */

$aluno = 'Rafael';
$nota = 7.5;

if ($nota >= 9) {
    $conceito = 'A';
} else if ($nota >= 7) {
    $conceito = 'B';
} else if ($nota >= 5) {
    $conceito = 'C';
} else {
    $conceito = 'D';
}

echo "$aluno tirou $nota: conceito $conceito\n";

// Se o teste de >= 5 viesse primeiro, uma nota 9.5 cairia nele (9.5 >= 5 é verdade)
// e o conceito seria C: o PHP para no PRIMEIRO if verdadeiro.
