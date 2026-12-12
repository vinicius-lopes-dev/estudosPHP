<?php
/*
 * Exercício 10 — O Pódio da Corrida
 * Nível 2 — Básico
 *
 * Enunciado:
 * O array $chegada está na ordem em que as pessoas cruzaram a linha.
 * 1. Com foreach ($chegada as $indice => $corredor), exiba a posição de
 *    cada um, começando do 1º (o índice começa em 0!).
 * 2. Para os 3 primeiros, acrescente " - medalha!" (use if).
 *
 * Saída esperada:
 *   1º lugar: Rita - medalha!
 *   2º lugar: Caio - medalha!
 *   3º lugar: Lia - medalha!
 *   4º lugar: Téo
 *   5º lugar: Nina
 *
 * Restrições:
 * - Use for e foreach (sem do-while, switch e break).
 */

$chegada = ['Rita', 'Caio', 'Lia', 'Téo', 'Nina'];

// Escreva seu código abaixo:
foreach ($chegada as $podio => $atleta) {
    if ($podio < 3) {
        echo ($podio + 1) . "º. Lugar: $atleta - medalha!\n";
    } else {
        echo ($podio + 1) . "º. Lugar: $atleta\n";
    }
}
