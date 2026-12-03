<?php
/*
 * Gabarito — Exercício 03: Par ou Ímpar
 * Nível 1 — Iniciante
 */

$numero = 37;

$ehPar = $numero % 2 == 0;

if ($ehPar) {
    echo "$numero é par\n";
} else {
    echo "$numero é ímpar\n";
}

/*
 * Alternativa com operador ternário (veja o ex21):
 *
 * $tipo = $numero % 2 == 0 ? 'par' : 'ímpar';
 * echo "$numero é $tipo\n";
 */
