<?php
/*
 * Gabarito — Exercício 19: A Apuração da Votação
 * Bônus — Intermediário
 */

$votos = ['Lia', 'Rui', 'Lia', 'Téo', 'Lia', 'Rui', 'Téo', 'Rui', 'Rui'];

$contagem = [
    'Lia' => 0,
    'Rui' => 0,
    'Téo' => 0
];

foreach ($votos as $voto) {
    $contagem[$voto]++;
}

$vencedor = '';
$maisVotos = 0;

foreach ($contagem as $candidato => $total) {
    echo "$candidato: $total votos\n";
    if ($total > $maisVotos) {
        $maisVotos = $total;
        $vencedor = $candidato;
    }
}

$totalVotos = count($votos);
echo "Total de votos: $totalVotos\n";
echo "Vencedor: $vencedor com $maisVotos votos\n";
