<?php
/*
 * Gabarito — Exercício 21: O Campeonato do Bairro (Desafio Final)
 * Nível 4 — Desafio
 */

$times = ['Leões', 'Águias', 'Tubarões', 'Lobos'];

$jogos = [
    ['casa' => 'Leões',    'golsCasa' => 2, 'visitante' => 'Águias',   'golsVisitante' => 1],
    ['casa' => 'Tubarões', 'golsCasa' => 0, 'visitante' => 'Lobos',    'golsVisitante' => 0],
    ['casa' => 'Leões',    'golsCasa' => 1, 'visitante' => 'Tubarões', 'golsVisitante' => 1],
    ['casa' => 'Águias',   'golsCasa' => 3, 'visitante' => 'Lobos',    'golsVisitante' => 0],
    ['casa' => 'Lobos',    'golsCasa' => 2, 'visitante' => 'Leões',    'golsVisitante' => 2],
    ['casa' => 'Águias',   'golsCasa' => 1, 'visitante' => 'Tubarões', 'golsVisitante' => 2]
];

$pontos = ['Leões' => 0, 'Águias' => 0, 'Tubarões' => 0, 'Lobos' => 0];
$gols   = ['Leões' => 0, 'Águias' => 0, 'Tubarões' => 0, 'Lobos' => 0];

// a) Os jogos: resultado, pontos, gols e empates
$empates = 0;
$totalGols = 0;
$i = 0;

while ($i < count($jogos)) {
    $casa = $jogos[$i]['casa'];
    $visitante = $jogos[$i]['visitante'];
    $golsCasa = $jogos[$i]['golsCasa'];
    $golsVisitante = $jogos[$i]['golsVisitante'];
    $numero = $i + 1;

    if ($golsCasa > $golsVisitante) {
        $resultado = "$casa venceu";
        $pontos[$casa] += 3;
    } else if ($golsVisitante > $golsCasa) {
        $resultado = "$visitante venceu";
        $pontos[$visitante] += 3;
    } else {
        $resultado = "empate";
        $pontos[$casa] += 1;
        $pontos[$visitante] += 1;
        $empates++;
    }

    $gols[$casa] += $golsCasa;
    $gols[$visitante] += $golsVisitante;
    $totalGols += $golsCasa + $golsVisitante;

    echo "Jogo $numero: $casa $golsCasa x $golsVisitante $visitante → $resultado\n";
    $i++;
}

// b) A classificação, na ordem de $times
echo "\nClassificação:\n";
$i = 0;
while ($i < count($times)) {
    $time = $times[$i];
    echo "$time: $pontos[$time] pontos, $gols[$time] gols\n";
    $i++;
}

// c) Empates e média de gols
$quantidadeJogos = count($jogos);
$media = $totalGols / $quantidadeJogos;
echo "\nEmpates: $empates de $quantidadeJogos jogos\n";
echo "Gols: $totalGols (média de $media por jogo)\n";

// d) O campeão: mais pontos; em caso de empate em pontos, mais gols
$campeao = $times[0];
$i = 1;
while ($i < count($times)) {
    $time = $times[$i];
    if ($pontos[$time] > $pontos[$campeao] ||
        ($pontos[$time] == $pontos[$campeao] && $gols[$time] > $gols[$campeao])) {
        $campeao = $time;
    }
    $i++;
}

// Houve empate em pontos no topo? Conta quantos times têm a pontuação do campeão
$noTopo = 0;
$i = 0;
while ($i < count($times)) {
    if ($pontos[$times[$i]] == $pontos[$campeao]) {
        $noTopo++;
    }
    $i++;
}

$desempate = $noTopo > 1 ? " (desempate por gols)" : "";
echo "Campeão: $campeao com $pontos[$campeao] pontos$desempate\n";
