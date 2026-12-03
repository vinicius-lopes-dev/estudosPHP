<?php
/*
 * Exercício 17 — Boletim com Situação Final
 * Nível 4 — Desafio
 *
 * Enunciado:
 * A partir do array $turma abaixo, para CADA um dos 3 alunos:
 * 1. Calcule a média das 3 notas.
 * 2. Defina a situação com if / else if / else:
 *    - Se a frequência for menor que 75     → "Reprovado por falta"
 *      (mesmo que a média seja alta!)
 *    - Se a média for maior ou igual a 7    → "Aprovado"
 *    - Se a média for maior ou igual a 5    → "Recuperação"
 *    - Caso contrário                       → "Reprovado por nota"
 * 3. Exiba uma linha por aluno: "Ana - Média: 8 - Frequência: 90% - Aprovado".
 * 4. Por fim, usando &&, verifique se TODOS os alunos foram aprovados e
 *    exiba "Turma 100% aprovada!" ou "Nem todos os alunos foram aprovados.".
 *
 * Dica: guarde a situação de cada aluno em uma variável (ex.: $situacaoAna)
 *       para conseguir usá-la no item 4.
 *
 * Restrições:
 * - Use apenas PHP básico (acesso direto pelos índices, if/else, sem laços).
 */

$turma = [
    ['nome' => 'Ana',    'notas' => [8, 7.5, 8.5], 'frequencia' => 90],
    ['nome' => 'Bruno',  'notas' => [9, 8, 10],    'frequencia' => 75],
    ['nome' => 'Camila', 'notas' => [5, 6, 4],     'frequencia' => 85]
];

// Escreva seu código abaixo:
$medidaAluno1 = ($turma[0]['notas'][0] + $turma[0]['notas'][1] + $turma[0]['notas'][2]) / 3;
$medidaAluno2 = ($turma[1]['notas'][0] + $turma[0]['notas'][1] + $turma[0]['notas'][2]) / 3;
$medidaAluno3 = ($turma[2]['notas'][0] + $turma[0]['notas'][1] + $turma[0]['notas'][2]) / 3;


if ($turma[0]['frequencia']  < 75) {
    echo $turma[0]['nome'] . ' | Média: ' . $medidaAluno1 . ' | Frequencia: ' . $turma[0]['frequencia'] . ' | REPROVADO POR FREQUENCIA' . "\n";
    $situacaoAna = false;
} else if ($medidaAluno1 >= 7) {
    echo $turma[0]['nome'] . ' | Média: ' . $medidaAluno1 . ' | Frequencia: ' . $turma[0]['frequencia'] . ' | APROVADA' . "\n";
    $situacaoAna = true;
} else if (($medidaAluno1 < 7) && ($medidaAluno1 >= 5)) {
    $turma[0]['nome'] . ' | Média: ' . $medidaAluno1 . ' | Frequencia: ' . $turma[0]['frequencia'] . ' | RECUPERAÇÃO' . "\n";
    $situacaoAna = false;
} else {
    $turma[0]['nome'] . ' | Média: ' . $medidaAluno1 . ' | Frequencia: ' . $turma[0]['frequencia'] . ' | REPROVADO POR NOTA' . "\n";
    $situacaoAna = false;
}

if ($turma[1]['frequencia']  < 75) {
    echo $turma[1]['nome'] . ' | Média: ' . $medidaAluno1 . ' | Frequencia: ' . $turma[1]['frequencia'] . ' | REPROVADO POR FREQUENCIA' . "\n";
    $situacaoBruno = false;
} else if ($medidaAluno1 >= 7) {
    echo $turma[1]['nome'] . ' | Média: ' . $medidaAluno1 . ' | Frequencia: ' . $turma[1]['frequencia'] . ' | APROVADA' . "\n";
    $situacaoBruno = true;
} else if (($medidaAluno1 < 7) && ($medidaAluno1 >= 5)) {
    $turma[1]['nome'] . ' | Média: ' . $medidaAluno1 . ' | Frequencia: ' . $turma[1]['frequencia'] . ' | RECUPERAÇÃO' . "\n";
    $situacaoBruno = false;
} else {
    $turma[1]['nome'] . ' | Média: ' . $medidaAluno1 . ' | Frequencia: ' . $turma[1]['frequencia'] . ' | REPROVADO POR NOTA' . "\n";
    $situacaoBruno = false;
}

if ($turma[2]['frequencia']  < 75) {
    echo $turma[2]['nome'] . ' | Média: ' . $medidaAluno1 . ' | Frequencia: ' . $turma[2]['frequencia'] . ' | REPROVADO POR FREQUENCIA' . "\n";
    $situacaoCamila = false;
} else if ($medidaAluno1 >= 7) {
    echo $turma[2]['nome'] . ' | Média: ' . $medidaAluno1 . ' | Frequencia: ' . $turma[2]['frequencia'] . ' | APROVADA' . "\n";
    $situacaoCamila = true;
} else if (($medidaAluno1 < 7) && ($medidaAluno1 >= 5)) {
    $turma[2]['nome'] . ' | Média: ' . $medidaAluno1 . ' | Frequencia: ' . $turma[2]['frequencia'] . ' | RECUPERAÇÃO' . "\n";
    $situacaoCamila = false;
} else {
    $turma[2]['nome'] . ' | Média: ' . $medidaAluno1 . ' Frequencia: ' . $turma[2]['frequencia'] . ' | REPROVADO POR NOTA' . "\n";
    $situacaoCamila = false;
}

if ($situacaoAna && $situacaoBruno && $situacaoCamila){
    echo "Turma 100% aprovada!\n";
}else{
    echo "Nem todos os alunos foram aprovados.\n";
}