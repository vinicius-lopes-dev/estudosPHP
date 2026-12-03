<?php
/*
 * Gabarito — Exercício 17: Par ou Ímpar com Ternário
 * Bônus — Iniciante
 */

$numero = 1;

while ($numero <= 10) {
    $tipo = $numero % 2 == 0 ? 'par' : 'ímpar';
    echo "$numero é $tipo\n";
    $numero++;
}
