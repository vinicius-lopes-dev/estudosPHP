<?php
/*
 * Exercício 12 — Quantos Passaram?
 * Nível 3 — Intermediário
 *
 * Enunciado:
 * 1. Com while, percorra o array $notas abaixo.
 * 2. Conte quantas notas são maiores ou iguais a 7 (crie um contador
 *    $aprovados antes do laço).
 * 3. Some todas as notas para calcular a média da turma.
 * 4. Exiba "3 de 6 alunos aprovados" e "Média da turma: 6.5".
 *
 * Saída esperada:
 *   3 de 6 alunos aprovados
 *   Média da turma: 6.5
 *
 * Restrições:
 * - Use while (sem for, foreach e break).
 */

$notas = [8, 5.5, 9, 4, 7, 5.5];


$i = 0;
$somaNotas = 0;
$aprovado = 0;  

while ($i < count($notas)) {
    $somaNotas += $notas[$i];
    if ($notas[$i] >= 7) {
        $aprovado += 1;
    }
    $i++;
}

$media = $somaNotas / count($notas);

echo $aprovado . " de " . count($notas) ." alunos aprovados\n";
echo "Média da turma: $media\n";
// Escreva seu código abaixo:
