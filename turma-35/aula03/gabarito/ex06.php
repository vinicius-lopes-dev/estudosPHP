<?php
/*
 * Gabarito — Exercício 06: Mariazinha Pode Sair?
 * Nível 2 — Básico
 */

$nome = 'Mariazinha';

$fezDever     = true;
$lavouLouca   = false;
$tirouNotaBoa = true;

$podeSair = ($fezDever && $lavouLouca) || $tirouNotaBoa;

if ($fezDever) {
    echo "$nome fez o dever\n";
}

if ($lavouLouca) {
    echo "$nome lavou a louça\n";
}

if ($tirouNotaBoa) {
    echo "$nome tirou nota boa na prova\n";
}

if ($podeSair) {
    echo "$nome pode sair!\n";
} else {
    echo "$nome não pode sair.\n";
}
