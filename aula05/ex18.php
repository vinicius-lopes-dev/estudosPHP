<?php
/*
 * Exercício 18 — A Playlist de Trás para Frente
 * Bônus — Básico
 *
 * Enunciado:
 * O foreach sempre anda do primeiro para o último. Para andar ao contrário,
 * o for resolve.
 * 1. Com for, exiba as músicas da ÚLTIMA para a PRIMEIRA, numeradas pela
 *    posição original.
 *    Dica: o último índice é count($musicas) - 1, e a condição é $i >= 0.
 *
 * Saída esperada:
 *   5. Faixa Bônus
 *   4. Domingo de Sol
 *   3. Estrada Velha
 *   2. Café Forte
 *   1. Abertura
 *
 * Restrições:
 * - Use for e foreach (sem do-while, switch e break).
 */

$musicas = ['Abertura', 'Café Forte', 'Estrada Velha', 'Domingo de Sol', 'Faixa Bônus'];

for ($i = count($musicas) - 1; $i >= 0; $i--) {
    echo ($i + 1) . ". " . $musicas[$i] . "\n";
};

// Escreva seu código abaixo:
