<?php
/*
 * Gabarito — Exercício 17: Boletim com Situação Final
 * Nível 4 — Desafio
 */

$turma = [
    ['nome' => 'Ana',    'notas' => [8, 7.5, 8.5], 'frequencia' => 90],
    ['nome' => 'Bruno',  'notas' => [9, 8, 10],    'frequencia' => 70],
    ['nome' => 'Camila', 'notas' => [5, 6, 4],     'frequencia' => 85]
];

// --- Aluno 1 ---
$aluno1 = $turma[0];
$media1 = ($aluno1['notas'][0] + $aluno1['notas'][1] + $aluno1['notas'][2]) / 3;

if ($aluno1['frequencia'] < 75) {
    $situacao1 = 'Reprovado por falta';
} else if ($media1 >= 7) {
    $situacao1 = 'Aprovado';
} else if ($media1 >= 5) {
    $situacao1 = 'Recuperação';
} else {
    $situacao1 = 'Reprovado por nota';
}

echo $aluno1['nome'] . " - Média: $media1 - Frequência: " . $aluno1['frequencia'] . "% - $situacao1\n";

// --- Aluno 2 ---
$aluno2 = $turma[1];
$media2 = ($aluno2['notas'][0] + $aluno2['notas'][1] + $aluno2['notas'][2]) / 3;

if ($aluno2['frequencia'] < 75) {
    $situacao2 = 'Reprovado por falta';
} else if ($media2 >= 7) {
    $situacao2 = 'Aprovado';
} else if ($media2 >= 5) {
    $situacao2 = 'Recuperação';
} else {
    $situacao2 = 'Reprovado por nota';
}

echo $aluno2['nome'] . " - Média: $media2 - Frequência: " . $aluno2['frequencia'] . "% - $situacao2\n";

// --- Aluno 3 ---
$aluno3 = $turma[2];
$media3 = ($aluno3['notas'][0] + $aluno3['notas'][1] + $aluno3['notas'][2]) / 3;

if ($aluno3['frequencia'] < 75) {
    $situacao3 = 'Reprovado por falta';
} else if ($media3 >= 7) {
    $situacao3 = 'Aprovado';
} else if ($media3 >= 5) {
    $situacao3 = 'Recuperação';
} else {
    $situacao3 = 'Reprovado por nota';
}

echo $aluno3['nome'] . " - Média: $media3 - Frequência: " . $aluno3['frequencia'] . "% - $situacao3\n";

// --- Resultado da turma ---
$todosAprovados = $situacao1 == 'Aprovado' && $situacao2 == 'Aprovado' && $situacao3 == 'Aprovado';

if ($todosAprovados) {
    echo "Turma 100% aprovada!\n";
} else {
    echo "Nem todos os alunos foram aprovados.\n";
}
