<?php
/*
 * Exercício 08 — Somando de 1 a 100
 * Nível 2 — Básico
 *
 * Enunciado:
 * 1. Com while, some todos os números de 1 a 100.
 * 2. Guarde a soma numa variável $soma (o "acumulador"), criada ANTES do laço.
 * 3. Depois do laço, exiba o resultado.
 *
 * Pegadinha: o que acontece se o $soma = 0 ficar DENTRO do laço? Teste e
 * explique num comentário.
 *
 * Saída esperada:
 *   A soma de 1 a 100 é 5050
 *
 * Restrições:
 * - Use while (sem for, foreach e break).
 */

// Escreva seu código abaixo:

// se a soma ficar dentro do laço, toda vez que passar o laço, soma fica zero, pois vai estar explicito no loop

$iniciador = 1;
$final = 100;
$soma = 0;

while ($iniciador <= $final) {
    $soma = $soma + $iniciador;
    $iniciador++;
}

echo $soma ."\n";