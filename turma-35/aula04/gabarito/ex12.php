<?php
/*
 * Gabarito — Exercício 12: Quantos Passaram?
 * Nível 3 — Intermediário
 */

$notas = [8, 5.5, 9, 4, 7, 5.5];
$i = 0;
$aprovados = 0;
$soma = 0;

while ($i < count($notas)) {
    if ($notas[$i] >= 7) {
        $aprovados++;
    }
    $soma += $notas[$i];
    $i++;
}

$quantidade = count($notas);
$media = $soma / $quantidade;

echo "$aprovados de $quantidade alunos aprovados\n";
echo "Média da turma: $media\n";
