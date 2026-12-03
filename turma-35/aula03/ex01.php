<?php
/*
 * Exercício 01 — Comparando Valores com var_dump()
 * Nível 1 — Iniciante
 *
 * Enunciado:
 * 1. Crie as variáveis $valor1 = 15 e $valor2 = 20.
 * 2. Guarde em variáveis o resultado de cada comparação abaixo:
 *    - $valor1 é igual a $valor2?            (==)
 *    - $valor1 é diferente de $valor2?       (!=)
 *    - $valor1 é menor que $valor2?          (<)
 *    - $valor1 é maior que $valor2?          (>)
 *    - $valor1 é menor ou igual a $valor2?   (<=)
 *    - $valor1 é maior ou igual a $valor2?   (>=)
 * 3. Exiba cada resultado com var_dump() e observe que o resultado
 *    de uma comparação é sempre um booleano (true ou false).
 *
 * Restrições:
 * - Use apenas PHP básico (sem laços e sem condicionais).
 */

// Escreva seu código abaixo:
$valor1 = 15;
$valor2 = 20;

var_dump($valor1 == $valor2);
var_dump($valor1 != $valor2);
var_dump($valor1 < $valor2);
var_dump($valor1 > $valor2);
var_dump($valor1 >= $valor2);
var_dump($valor1 <= $valor2);