<?php
/*
 * Gabarito — Exercício 08: Soma e Média das Notas
 * Nível 2 — Básico
 */

$notas = [7.5, 9, 6, 8.5, 4];
$soma = 0;
$boas = 0;

foreach ($notas as $nota) {
    $soma += $nota;
    if ($nota >= 7) {
        $boas++;
    }
}

$media = $soma / count($notas);

echo "Soma: $soma\n";
echo "Média: $media\n";
echo "Notas maiores ou iguais a 7: $boas\n";
