<?php
/*
 * Gabarito — Exercício 12: O Melhor da Turma
 * Nível 3 — Intermediário
 */

$notas = [
    'Helena' => 8.5,
    'Igor'   => 5,
    'Joana'  => 9.5,
    'Kauã'   => 6.5,
    'Lívia'  => 7
];

$aprovados = 0;
$soma = 0;
$maiorNota = 0;
$melhorAluno = '';

foreach ($notas as $aluno => $nota) {
    if ($nota >= 7) {
        echo "$aluno: $nota - Aprovado\n";
        $aprovados++;
    } else {
        echo "$aluno: $nota - Reprovado\n";
    }

    $soma += $nota;

    if ($nota > $maiorNota) {
        $maiorNota = $nota;
        $melhorAluno = $aluno;
    }
}

$quantidade = count($notas);
$media = $soma / $quantidade;

echo "Aprovados: $aprovados de $quantidade\n";
echo "Média da turma: $media\n";
echo "Maior nota: $melhorAluno ($maiorNota)\n";
