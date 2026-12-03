<?php
/*
 * Gabarito — Exercício 07: Entrada no Cinema
 * Nível 2 — Básico
 */

$idade = 14;
$acompanhadoDosPais = true;

$podeEntrar = $idade >= 16 || $acompanhadoDosPais;

var_dump($podeEntrar);

if ($podeEntrar) {
    echo "Entrada liberada\n";
} else {
    echo "Entrada negada\n";
}

/*
 * Alternativa com operador ternário:
 *
 * echo $podeEntrar ? "Entrada liberada\n" : "Entrada negada\n";
 */
