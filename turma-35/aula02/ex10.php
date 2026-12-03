<?php
/*
 * Exercício 10 — Conversor de Temperaturas Guardadas em Array
 * Nível 2 — Básico
 *
 * Enunciado:
 * 1. Crie um array indexado $celsius com 3 temperaturas: 0, 25 e 100.
 * 2. Crie um novo array indexado $fahrenheit onde cada posição guarda a conversão
 *    da posição correspondente de $celsius usando a fórmula:
 *    F = (C * 9 / 5) + 32
 * 3. Exiba na tela as 3 conversões (ex.: "0 °C = 32 °F").
 *
 * Restrições:
 * - Use apenas PHP básico (sem laços e sem condicionais).
 */

// Escreva seu código abaixo:

$celsius = [0, 25, 100];
$fahrenheit = [
    $f = ($celsius[0] * 9 / 5) + 32,
    $f = ($celsius[1] * 9 / 5) + 32,
    $f = ($celsius[2] * 9 / 5) + 32,
];

echo $celsius[0] . ' ºC = ' . $fahrenheit[0] . ' ºF' . "\n";
echo $celsius[1] . ' ºC = ' . $fahrenheit[1] . ' ºF' . "\n";
echo $celsius[2] . ' ºC = ' . $fahrenheit[2] . ' ºF' . "\n";
