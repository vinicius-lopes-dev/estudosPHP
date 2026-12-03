<?php
/*
 * Exercício 06 — Trocando Valores de Posição (Swap)
 * Nível 2 — Básico
 *
 * Enunciado:
 * O array abaixo está com o primeiro e o último lugar do pódio invertidos:
 *   $podio = ['Bronze', 'Prata', 'Ouro'];
 *
 * 1. Utilizando uma variável auxiliar $temp, troque o valor do índice 0 com
 *    o valor do índice 2 (sem redigitar os textos 'Ouro' e 'Bronze' diretamente).
 * 2. Exiba a ordem corrigida usando echo ou print_r($podio).
 *
 * Dica:
 * - Guarde $podio[0] em $temp antes de sobrescrever $podio[0].
 *
 * Restrições:
 * - Use apenas PHP básico (sem laços, sem condicionais e sem array_reverse).
 */

$podio = ['Bronze', 'Prata', 'Ouro'];
$temp = $podio[0];
$podio[0] = $podio[2];
$podio[2] = $temp;
print_r($podio);


// Escreva seu código abaixo:
