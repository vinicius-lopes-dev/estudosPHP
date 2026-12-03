<?php
/*
 * Exercício 18 — O Real que Dobra
 * Bônus — Básico
 *
 * Enunciado:
 * Uma aposta começa com R$ 1 e o valor DOBRA a cada dia.
 * Em quantos dias o valor passa de R$ 1000?
 * 1. Com while, dobre o valor ENQUANTO ele for menor ou igual a 1000,
 *    contando os dias.
 * 2. Exiba cada dia e, no final, a resposta.
 *
 * Repare: aqui você NÃO sabe quantas vezes o laço vai rodar. É para isso
 * que o while serve.
 *
 * Saída esperada:
 *   Dia 1: R$ 2
 *   Dia 2: R$ 4
 *   ...
 *   Dia 10: R$ 1024
 *   Em 10 dias o valor passou de R$ 1000.
 *
 * Restrições:
 * - Use while (sem for, foreach e break).
 */

// Escreva seu código abaixo:

$valor = 1;
$dia = 1;

while ($valor <= 1000) {
    $valor += $valor;
    echo "Dia $dia: R$ $valor\n";
    $dia++;
}
