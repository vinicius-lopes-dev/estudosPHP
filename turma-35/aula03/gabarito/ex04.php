<?php
/*
 * Gabarito — Exercício 04: Aprovado ou Reprovado
 * Nível 1 — Iniciante
 */

$aluno = 'Pedro';
$nota1 = 6.5;
$nota2 = 8.5;

$media = ($nota1 + $nota2) / 2;

if ($media >= 7) {
    echo "$aluno foi aprovado com média $media\n";
} else {
    echo "$aluno foi reprovado com média $media\n";
}
