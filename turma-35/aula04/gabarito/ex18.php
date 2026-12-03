<?php
/*
 * Gabarito — Exercício 18: O Real que Dobra
 * Bônus — Básico
 */

$valor = 1;
$dias = 0;

while ($valor <= 1000) {
    $valor = $valor * 2;
    $dias++;
    echo "Dia $dias: R$ $valor\n";
}

echo "Em $dias dias o valor passou de R$ 1000.\n";
