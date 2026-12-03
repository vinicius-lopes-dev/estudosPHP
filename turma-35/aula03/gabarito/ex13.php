<?php
/*
 * Gabarito — Exercício 13: Calculadora de IMC
 * Nível 3 — Intermediário
 */

$peso   = readline("Seu peso (kg): ");
$altura = readline("Sua altura (m): ");

$imc = $peso / ($altura * $altura);

echo "Seu IMC é: $imc\n";

if ($imc < 18.5) {
    echo "Classificação: Abaixo do peso\n";
} else if ($imc < 25) {
    echo "Classificação: Peso normal\n";
} else if ($imc < 30) {
    echo "Classificação: Sobrepeso\n";
} else {
    echo "Classificação: Obesidade\n";
}
