<?php
/*
 * Exercício 21 — Primeiro Ternário: Par ou Ímpar em Uma Linha
 * Bônus — Operador Ternário (Iniciante)
 *
 * O operador ternário é um "if/else de uma linha" que DEVOLVE um valor:
 *
 *     $resultado = condicao ? valorSeVerdadeiro : valorSeFalso;
 *
 * Enunciado:
 * 1. Crie a variável $numero = 42.
 * 2. Usando o operador ternário, guarde em $tipo a palavra 'par' ou 'ímpar'
 *    (use $numero % 2 == 0 como condição).
 * 3. Exiba "42 é par" usando interpolação.
 * 4. Compare com a sua solução do ex03.php: o que mudou?
 *  em uma única linha foi feito toda a condicional
 *
 * Restrições:
 * - Use o operador ternário (sem if/else e sem laços).
 */

// Escreva seu código abaixo:
$numero = 42;

$tipo = $numero % 2 == 0?"Par":"Ímpar";
echo $numero ." é " . $tipo;