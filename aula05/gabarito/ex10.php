<?php
/*
 * Gabarito — Exercício 10: O Pódio da Corrida
 * Nível 2 — Básico
 */

$chegada = ['Rita', 'Caio', 'Lia', 'Téo', 'Nina'];

foreach ($chegada as $indice => $corredor) {
    $posicao = $indice + 1;
    if ($posicao <= 3) {
        echo $posicao . "º lugar: $corredor - medalha!\n";
    } else {
        echo $posicao . "º lugar: $corredor\n";
    }
}
