<?php
/*
 * Exercício 04 — A Tabuada de Qualquer Número
 * Nível 1 — Iniciante
 *
 * Enunciado:
 * Como na aula: a tabuada, mas o número vem do terminal.
 * 1. Use readline() e trim() para perguntar "Qual é o número? " e guarde em $n.
 * 2. Com for, exiba a tabuada de $n, do 1 ao 10.
 * 3. Guarde a multiplicação numa variável $produto antes de exibir.
 *
 * Exemplo (digitando 8):
 *   Qual é o número? 8
 *   8 x 1 = 8
 *   8 x 2 = 16
 *   ...
 *   8 x 10 = 80
 *
 * Restrições:
 * - Use for e foreach (sem do-while, switch e break).
 */

// Escreva seu código abaixo:

$numero = 8;

for ($i = 1; $i <= 10; $i++) { 
    $resultado = $numero * $i;
    echo "$numero X $i = $resultado \n";
}