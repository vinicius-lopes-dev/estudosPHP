<?php
/*
 * Exercício 14 — Boletim de Turma (Média Individual e Média Geral)
 * Nível 3 — Intermediário
 *
 * Enunciado:
 * Dado o array $turma com 3 alunos e suas respectivas 3 notas:
 * 1. Calcule a média de cada aluno e salve em uma nova chave 'media' dentro do
 *    próprio array de cada aluno (ex.: $turma[0]['media'] = ...).
 * 2. Calcule a $mediaGeral da turma a partir das 3 médias calculadas.
 * 3. Exiba o nome e a média de cada aluno, seguidos da média geral da turma.
 *
 * Restrições:
 * - Use apenas PHP básico (sem laços e sem condicionais).
 */
// Escreva seu código abaixo:
$turma = [
    [
        'nome' => 'Ana',
        'notas' => [8.0, 7.0, 9.0]
    ],
    [
        'nome' => 'Bruno',
        'notas' => [6.0, 7.5, 7.5]
    ],
    [
        'nome' => 'Carla',
        'notas' => [9.0, 9.5, 8.5]
    ],
];

$turma[0]['media'] = $media = (float)($turma[0]['notas'][0] + $turma[0]['notas'][1] + $turma[0]['notas'][2]) / count($turma[0]['notas']);
$turma[1]['media'] = $media = (float)($turma[1]['notas'][0] + $turma[1]['notas'][1] + $turma[1]['notas'][2]) / count($turma[1]['notas']);
$turma[2]['media'] = $media = (float)($turma[2]['notas'][0] + $turma[2]['notas'][1] + $turma[2]['notas'][2]) / count($turma[2]['notas']);

$mediaGeral = (float)($turma[0]['media'] + $turma[1]['media'] + $turma[2]['media']) / count($turma);

echo "NOME  | MEDIA\n";;
echo $turma[0]['nome'] .'   | '. $turma[0]['media'] . "\n";
echo $turma[1]['nome'] .' | '.  $turma[1]['media'] . "\n";
echo $turma[2]['nome'] .' | '.  $turma[2]['media'] . "\n";
echo "________________\nMedia Geral: $mediaGeral";
