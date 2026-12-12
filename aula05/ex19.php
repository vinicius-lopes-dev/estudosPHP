<?php
/*
 * Exercício 19 — A Apuração da Votação
 * Bônus — Intermediário
 *
 * Enunciado:
 * O array $votos tem um voto por pessoa. O array $contagem começa com
 * zero para cada candidato.
 * 1. Com foreach ($votos as $voto), some 1 no candidato votado:
 *    $contagem[$voto]++;
 * 2. Com outro foreach ($contagem as $candidato => $total), exiba o
 *    resultado de cada um.
 * 3. Descubra o vencedor (sem max()) e exiba o total de votos.
 *
 * Saída esperada:
 *   Lia: 3 votos
 *   Rui: 4 votos
 *   Téo: 2 votos
 *   Total de votos: 9
 *   Vencedor: Rui com 4 votos
 *
 * Restrições:
 * - Use for e foreach (sem do-while, switch e break). Sem max(), min(), array_sum() ou outras funções prontas de array (count() pode).
 */

$votos = ['Lia', 'Rui', 'Lia', 'Téo', 'Lia', 'Rui', 'Téo', 'Rui', 'Rui'];

$contagem = [
    'Lia' => 0,
    'Rui' => 0,
    'Téo' => 0
];

// Escreva seu código abaixo:
$votosVencedor = 0;
$totalVotos = 0;
$vencedor = "";

foreach ($votos as $voto) {
    $contagem[$voto]++;
}
foreach ($contagem as $candidato => $votos) {
    echo $candidato . ': ' . $votos . " votos\n";
    $totalVotos += $votos;
    if ($votosVencedor < $votos) {
        $vencedor = $candidato;
        $votosVencedor = $votos;
    }
}

echo "Total de votos: " . $totalVotos . "\n";
echo "Vencedor: " . $vencedor . " com " . $votosVencedor . " votos\n";
