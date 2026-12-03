<?php
/*
 * Exercício 04 — Aprovado ou Reprovado
 * Nível 1 — Iniciante
 *
 * Enunciado:
 * 1. Crie as variáveis $aluno = 'Pedro', $nota1 = 6.5 e $nota2 = 8.5.
 * 2. Calcule a média das duas notas e guarde em $media.
 * 3. Usando if/else, exiba:
 *    - "Pedro foi aprovado com média 7.5"  se a média for maior ou igual a 7;
 *    - "Pedro foi reprovado com média X"   caso contrário.
 *
 * Restrições:
 * - Use apenas PHP básico (if/else, sem laços).
 */

// Escreva seu código abaixo:

$aluno = 'Pedro';
$nota1 = 6.5;
$nota2 = 8.6;
$media = ($nota1 + $nota2) / 2;

if ($media >= 7.0) {
    echo "$aluno foi aprovado com média $media\n";
} else {
    echo "$aluno foi reprovado com média $media\n";
}