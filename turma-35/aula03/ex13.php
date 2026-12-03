<?php
/*
 * Exercício 13 — Calculadora de IMC
 * Nível 3 — Intermediário
 *
 * Enunciado:
 * 1. Use readline() para pedir o peso (em kg) e a altura (em metros).
 *    Ex.: peso 80 e altura 1.80
 * 2. Calcule o IMC com a fórmula: IMC = peso / (altura * altura).
 * 3. Usando if / else if / else, classifique o IMC:
 *    - menor que 18.5          → "Abaixo do peso"
 *    - de 18.5 até menor que 25 → "Peso normal"
 *    - de 25 até menor que 30   → "Sobrepeso"
 *    - 30 ou mais               → "Obesidade"
 * 4. Exiba o IMC calculado e a classificação.
 *
 * Restrições:
 * - Use apenas PHP básico (if / else if / else, sem laços).
 */

// Escreva seu código abaixo:

$peso = trim(readline("Digite seu peso: "));
$altura = trim(readline("Digite sua altura: "));

$imc = $peso / ($altura * $altura);

$abaixoDoPeso = $imc < 18.5;
$pesoNormal = ($imc > 18.5) || ($imc <25);
$sobrepeso = ($imc > 25) || ($imc < 30);
$obesidade = ($imc > 30);

if ($obesidade) {
    echo "Seu IMC é $imc\nVocê está obeso.\n";
}else if($sobrepeso){
    echo "Seu IMC é $imc\nVocê está sobrepeso.\n";
}else if($pesoNormal){
    echo "Seu IMC é $imc\nVocê está com peso ideal.\n";
}else if($abaixoDoPeso){
    echo "Seu IMC é $imc\nVocê está abaixo do peso ideal\n";
}else{
    echo "Não foi possível calcular seu IMC";
}
