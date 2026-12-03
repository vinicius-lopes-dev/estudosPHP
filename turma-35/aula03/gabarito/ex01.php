<?php
/*
 * Gabarito — Exercício 01: Comparando Valores com var_dump()
 * Nível 1 — Iniciante
 */

$valor1 = 15;
$valor2 = 20;

$igual       = $valor1 == $valor2;
$diferente   = $valor1 != $valor2;
$menor       = $valor1 < $valor2;
$maior       = $valor1 > $valor2;
$menorOuIgual = $valor1 <= $valor2;
$maiorOuIgual = $valor1 >= $valor2;

echo "$valor1 == $valor2: ";
var_dump($igual);
echo "$valor1 != $valor2: ";
var_dump($diferente);
echo "$valor1 < $valor2: ";
var_dump($menor);
echo "$valor1 > $valor2: ";
var_dump($maior);
echo "$valor1 <= $valor2: ";
var_dump($menorOuIgual);
echo "$valor1 >= $valor2: ";
var_dump($maiorOuIgual);
