<?php
/*
 * Gabarito — Exercício 09: Faixa Etária com else if
 * Nível 2 — Básico
 *
 * As condições começam pela maior idade: se testássemos ">= 13" primeiro,
 * um adulto de 30 anos também entraria nessa condição e seria
 * classificado como adolescente.
 */

$idade = readline("Sua idade: ");

if ($idade >= 60) {
    echo "Com $idade anos você é: idoso\n";
} else if ($idade >= 18) {
    echo "Com $idade anos você é: adulto\n";
} else if ($idade >= 13) {
    echo "Com $idade anos você é: adolescente\n";
} else if ($idade >= 0) {
    echo "Com $idade anos você é: criança\n";
} else {
    echo "Idade inválida\n";
}
