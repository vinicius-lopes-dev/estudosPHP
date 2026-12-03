<?php
/*
 * Exercício 13 — A Maior Temperatura da Semana
 * Nível 3 — Intermediário
 *
 * Enunciado:
 * 1. Use o array $temperaturas abaixo (uma por dia, de domingo a sábado).
 * 2. Com while, descubra a MAIOR e a MENOR temperatura.
 *    Dica: comece com $maior = $temperaturas[0] e, a cada volta, troque se
 *    achar uma maior.
 * 3. Exiba as duas.
 *
 * Pegadinha: echo "$maior°C" dá o aviso "Undefined variable $maior°C": o PHP
 * acha que o ° faz parte do nome da variável. Use concatenação:
 *   echo "Maior: " . $maior . "°C";
 *
 * Saída esperada:
 *   Maior: 34°C
 *   Menor: 21°C
 *
 * Restrições:
 * - Use while (sem for, foreach e break). Sem max() e min().
 */

$temperaturas = [28, 31, 25, 34, 21, 29, 30];

$i = 0;
$maiorTemperatura = $temperaturas[0];
$menorTemperatura = $temperaturas[0];

while ($i < count($temperaturas)) {
    if ($temperaturas[$i] > $maiorTemperatura) {
        $maiorTemperatura = $temperaturas[$i];
        //echo "Maior " . $maiorTemperatura . "\n";
    }
    if ($temperaturas[$i] < $menorTemperatura) {
        $menorTemperatura = $temperaturas[$i];
        //echo "Menor " . $menorTemperatura . "\n";
    }
    $i++;
}

echo "Maior temperatura é: " . $maiorTemperatura . "Cº\n";
echo "Menor temperatura é: " . $menorTemperatura . "Cº\n";
// Escreva seu código abaixo:
