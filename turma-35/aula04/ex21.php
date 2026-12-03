<?php
/*
 * Exercício 21 — O Campeonato do Bairro (Desafio Final)
 * Nível 4 — Desafio
 *
 * Enunciado:
 * Quatro times jogaram todos contra todos. Os resultados estão em $jogos.
 * Regras: vitória vale 3 pontos, empate vale 1 para cada time, derrota vale 0.
 *
 * a) Com while, percorra $jogos e, para cada jogo:
 *    - exiba "Jogo 1: Leões 2 x 1 Águias → Leões venceu" (ou "→ empate");
 *    - some os pontos de cada time em $pontos e os gols marcados em $gols
 *      (ex.: $pontos[$casa] += 3; $gols[$casa] += $golsCasa;);
 *    - conte quantos jogos terminaram empatados.
 * b) Com outro while (usando o array $times), exiba a classificação:
 *    "Leões: 5 pontos, 5 gols", um time por linha, na ordem de $times.
 * c) Exiba quantos jogos empataram e o total de gols, com a média por jogo.
 * d) Descubra o CAMPEÃO: quem tem mais pontos. Se dois times empatarem em
 *    pontos, ganha quem marcou mais gols. Exiba o campeão e, SÓ se houve
 *    empate em pontos no topo, acrescente " (desempate por gols)" usando
 *    um ternário.
 *
 * Saída esperada:
 *   Jogo 1: Leões 2 x 1 Águias → Leões venceu
 *   Jogo 2: Tubarões 0 x 0 Lobos → empate
 *   Jogo 3: Leões 1 x 1 Tubarões → empate
 *   Jogo 4: Águias 3 x 0 Lobos → Águias venceu
 *   Jogo 5: Lobos 2 x 2 Leões → empate
 *   Jogo 6: Águias 1 x 2 Tubarões → Tubarões venceu
 *
 *   Classificação:
 *   Leões: 5 pontos, 5 gols
 *   Águias: 3 pontos, 5 gols
 *   Tubarões: 5 pontos, 3 gols
 *   Lobos: 2 pontos, 2 gols
 *
 *   Empates: 3 de 6 jogos
 *   Gols: 15 (média de 2.5 por jogo)
 *   Campeão: Leões com 5 pontos (desempate por gols)
 *
 * Dicas:
 * - Dentro do while de $jogos, guarde cada informação numa variável
 *   ($casa = $jogos[$i]['casa'];) antes de comparar: o código fica legível.
 * - No item d, a condição para trocar o campeão tem duas partes, ligadas
 *   por || : "tem mais pontos" OU "tem os mesmos pontos E mais gols".
 *   Use parênteses para agrupar a segunda parte.
 * - Para saber se houve empate no topo, conte, num terceiro while, quantos
 *   times têm a mesma pontuação do campeão.
 * - Teste mudando um resultado: com o jogo 3 terminando 1 x 0 para os
 *   Leões, eles são campeões sem desempate (e a frase muda sozinha).
 *
 * Restrições:
 * - Use while (sem for, foreach e break), if/else, &&, || e ternário.
 * - Sem max(), sort(), array_keys() ou outras funções prontas de array
 *   (count() pode).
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

// Escreva seu código abaixo:

$empate = 0;
$totalGols = 0;
$i = 0;


while ($i < count($jogos)) {
    $casa = $jogos[$i]['casa'];
    $golsCasa = $jogos[$i]['golsCasa'];
    $visitante = $jogos[$i]['visitante'];
    $golsVisitante = $jogos[$i]['golsVisitante'];

    if ($golsCasa > $golsVisitante) {
        echo "Jogo " . ($i + 1) . " $casa $golsCasa X $golsVisitante $visitante => $casa Venceu!\n";
        $pontos[$jogos[$i]['casa']] += 3;
    } else if ($golsCasa == $golsVisitante) {
        echo "Jogo " . ($i + 1) . " $casa $golsCasa X $golsVisitante $visitante => Empate!\n";
        $pontos[$jogos[$i]['casa']] += 1;
        $pontos[$jogos[$i]['visitante']] += 1;
        $empate += 1;
    } else {
        echo "Jogo " . ($i + 1) . " $casa $golsCasa X $golsVisitante $visitante => $visitante Ganhou!\n";
        $pontos[$jogos[$i]['visitante']] += 3;
    }
    $gols[$jogos[$i]['casa']] += $golsCasa;
    $gols[$jogos[$i]['visitante']] += $golsVisitante;
    $totalGols += ($golsCasa + $golsVisitante);
    $i++;
}

echo "\n";
echo "CLASSIFICAÇÃO\n";

$i = 0;
while ($i < count($times)) {
    echo $times[$i] . ": " . $pontos[$times[$i]] . " pontos, " . $gols[$times[$i]] . " gols \n";
    $i++;
}

echo "\n";

$i = 0;

echo "Empates: " . $empate . " de " . count($jogos) . " jogos\n";
echo "Total de gols: " . $totalGols . " (" . ($totalGols / count($jogos)) . " por jogo)\n";

$maiorPontuacao = -1;
$maisGols = -1;
$campeao = "";
$desempatePorGols = false;

while ($i < count($times)) {
    $timeAtual = $times[$i];
    $pontosAtual = $pontos[$timeAtual];
    $golsAtual = $gols[$timeAtual];

    if ($pontosAtual > $maiorPontuacao) {
        $maiorPontuacao = $pontosAtual;
        $maisGols = $golsAtual;
        $campeao = $timeAtual;
        $desempatePorGols = false;
    } else if ($pontosAtual == $maiorPontuacao) {
        $desempatePorGols = true;
        if ($golsAtual > $maisGols) {
            $maisGols = $golsAtual;
            $campeao = $timeAtual;
        }
    }

    $i++;
}

if ($desempatePorGols) {
    echo "Campeão: $campeao com $maiorPontuacao pontos (Desempate por gols)";
} else {
    echo "Campeão: $campeao com $maiorPontuacao pontos";
}
