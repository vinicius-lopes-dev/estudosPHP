<?php
/*
 * Exercício 02 — Adicionando Novos Elementos ao Final do Array
 * Nível 1 — Iniciante
 *
 * Enunciado:
 * 1. Crie um array chamado $cores contendo inicialmente 3 cores:
 *    'Azul', 'Verde' e 'Amarelo'.
 * 2. Adicione mais 2 cores ao final do array usando a sintaxe $cores[] = ...
 *    (exemplo: 'Vermelho' e 'Roxo').
 * 3. Exiba a quantidade total de elementos usando count($cores).
 * 4. Exiba toda a estrutura do array usando print_r($cores).
 *
 * Restrições:
 * - Use apenas PHP básico (sem laços e sem condicionais).
 */

// Escreva seu código abaixo:
$cores = ['Azul', 'Verde', 'Amarelo'];
$cores[] = 'Vermelho';
$cores[] = 'Roxo';
echo count($cores);
echo "\n";
print_r($cores);
