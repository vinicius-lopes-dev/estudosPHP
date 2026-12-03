<?php
/*
 * Gabarito — Exercício 10: Positivo, Negativo ou Zero
 * Nível 2 — Básico
 */

$numero = readline("Digite um número: ");

if ($numero > 0) {
    echo "O número $numero é positivo\n";
} else if ($numero < 0) {
    echo "O número $numero é negativo\n";
} else {
    echo "O número é zero\n";
}

if ($numero > 100) {
    echo "$numero é maior que 100\n";
}
