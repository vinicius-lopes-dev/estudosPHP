<?php
/*
 * Gabarito — Exercício 15: O Boletim Completo
 * Nível 4 — Desafio
 */

$turma = [
    ['nome' => 'Helena', 'nota1' => 8, 'nota2' => 7,  'nota3' => 9, 'faltas' => 2],
    ['nome' => 'Igor',   'nota1' => 5, 'nota2' => 6,  'nota3' => 4, 'faltas' => 1],
    ['nome' => 'Joana',  'nota1' => 9, 'nota2' => 10, 'nota3' => 8, 'faltas' => 6],
    ['nome' => 'Kauã',   'nota1' => 6, 'nota2' => 5,  'nota3' => 7, 'faltas' => 0]
];

$aprovados = 0;
$recuperacao = 0;
$reprovados = 0;

foreach ($turma as $aluno) {
    $nome = $aluno['nome'];
    $faltas = $aluno['faltas'];
    $media = ($aluno['nota1'] + $aluno['nota2'] + $aluno['nota3']) / 3;

    if ($faltas > 5) {
        $situacao = 'Reprovado por falta';
        $reprovados++;
    } else if ($media >= 7) {
        $situacao = 'Aprovado';
        $aprovados++;
    } else if ($media >= 5) {
        $situacao = 'Recuperação';
        $recuperacao++;
    } else {
        $situacao = 'Reprovado por nota';
        $reprovados++;
    }

    echo "$nome - Média: $media - Faltas: $faltas - $situacao\n";
}

echo "Aprovados: $aprovados | Recuperação: $recuperacao | Reprovados: $reprovados\n";
