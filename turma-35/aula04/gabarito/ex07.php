<?php
/*
 * Gabarito — Exercício 07: Tabuada
 * Nível 2 — Básico
 */

$tabuada = 7;
$multiplicador = 1;

while ($multiplicador <= 10) {
    $resultado = $tabuada * $multiplicador;
    echo "$tabuada x $multiplicador = $resultado\n";
    $multiplicador++;
}
