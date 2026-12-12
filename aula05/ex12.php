<?php
/*
 * Exercício 12 — O Melhor da Turma
 * Nível 3 — Intermediário
 *
 * Enunciado:
 * O array $notas guarda aluno => nota.
 * 1. Com foreach, exiba "Helena: 8.5 - Aprovado" (nota >= 7) ou
 *    "... - Reprovado".
 * 2. Conte os aprovados e calcule a média da turma.
 * 3. Descubra quem tirou a MAIOR nota, sem max().
 *    Dica: guarde a maior nota até agora e o nome de quem tirou. A cada
 *    aluno, se a nota dele for maior, troque os dois.
 *
 * Saída esperada:
 *   Helena: 8.5 - Aprovado
 *   Igor: 5 - Reprovado
 *   Joana: 9.5 - Aprovado
 *   Kauã: 6.5 - Reprovado
 *   Lívia: 7 - Aprovado
 *   Aprovados: 3 de 5
 *   Média da turma: 7.3
 *   Maior nota: Joana (9.5)
 *
 * Restrições:
 * - Use for e foreach (sem do-while, switch e break). Sem max(), min(), array_sum() ou outras funções prontas de array (count() pode).
 */

$notas = [
    'Helena' => 8.5,
    'Igor'   => 5,
    'Joana'  => 9.5,
    'Kauã'   => 6.5,
    'Lívia'  => 7
];

// Escreva seu código abaixo:
$soma = 0;
$aprovados = 0;
$reprovados = 0;
$maiorNota = 0;
$maiorNotaNome = "";

foreach ($notas as $key => $value) {
    $soma += $value;
    if ($maiorNota <= $value) {
        $maiorNota = $value;
        $maiorNotaNome = $key;
    }
    if ($value >= 7) {
        $status = "APROVADO";
        $aprovados++;
    } else {
        $status = "REPROVADO";
        $reprovados++;
    }
    echo $key . ": " . $value . " " .  $status . "\n";
}
$media = $soma / count($notas);

echo "Aprovados: $aprovados de " .  count($notas) . "\n";
echo "Media da turma: $media\n";
echo "Maior nota: $maiorNotaNome ($maiorNota)\n";
