<?php
/*
 * Exercício 05 — Soma e Média com Elementos do Array
 * Nível 1 — Iniciante
 *
 * Enunciado:
 * 1. Crie um array $notas contendo os seguintes 4 valores: 8.0, 7.5, 9.0 e 6.5.
 * 2. Calcule a soma das 4 notas acessando diretamente cada índice do array
 *    ($notas[0], $notas[1], $notas[2], $notas[3]) e guarde em $soma.
 * 3. Calcule a média dividindo $soma por count($notas) e guarde em $media.
 * 4. Exiba a soma e a média com echo.
 *
 * Restrições:
 * - Use apenas PHP básico (sem laços, sem condicionais e sem array_sum).
 */

// Escreva seu código abaixo:
$notas = [8.0, 7.5, 9.0, 6.5];
$soma = $notas[0] + $notas[1] + $notas[2] + $notas[3];
$media = $soma / count($notas);
echo $media;
