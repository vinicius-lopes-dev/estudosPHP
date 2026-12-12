<?php
/*
 * Exercício 08 — Soma e Média das Notas
 * Nível 2 — Básico
 *
 * Enunciado:
 * 1. Com foreach, percorra o array $notas abaixo.
 * 2. Some todas as notas num acumulador $soma (criado ANTES do laço).
 * 3. Conte quantas notas são maiores ou iguais a 7 (um contador $boas).
 * 4. Calcule a média e exiba os resultados.
 *
 * Saída esperada:
 *   Soma: 35
 *   Média: 7
 *   Notas maiores ou iguais a 7: 3
 *
 * Restrições:
 * - Use for e foreach (sem do-while, switch e break). Sem max(), min(), array_sum() ou outras funções prontas de array (count() pode).
 */

$notas = [7.5, 9, 6, 8.5, 4];

// Escreva seu código abaixo:

$soma = 0;
$maioresQueSete = 0;

foreach ($notas as $valor) {
    $soma += $valor;
    if ($valor >= -7) {
        $maioresQueSete++;
    }
}

$media = $soma / count($notas);
echo "$media";