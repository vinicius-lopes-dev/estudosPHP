<?php
/*
 * Exercício 09 — Faixa Etária com else if
 * Nível 2 — Básico
 *
 * Enunciado:
 * 1. Use readline() para pedir a idade do usuário.
 * 2. Usando if / else if / else, classifique a idade:
 *    - 60 anos ou mais  → "idoso"
 *    - 18 anos ou mais  → "adulto"
 *    - 13 anos ou mais  → "adolescente"
 *    - 0 anos ou mais   → "criança"
 *    - qualquer outro valor (negativo) → "Idade inválida"
 * 3. Exiba a mensagem no formato: "Com 25 anos você é: adulto".
 *
 * Atenção: a ORDEM das condições importa! Pense no que acontece se você
 * testar "13 anos ou mais" antes de "18 anos ou mais".
 *
 * Restrições:
 * - Use apenas PHP básico (if / else if / else, sem laços).
 */

// Escreva seu código abaixo:

$idade = (int)(trim(readline("Digite sua idade: ")));
$idoso = $idade >= 60;
$adulto = (($idade >= 18) && ($idade < 60));
$adolescente = (($idade >= 13) && ($idade < 18));
$crianca = (($idade >= 0) && ($idade < 13));

if ($idade < 0) {
    echo "Idade inválida!\n";
} else if ($idoso) {
    echo "Com $idade anos você é: idoso\n";
} else if ($adulto) {
    echo "Com $idade anos você é: adulto\n";
} else if ($adolescente) {
    echo "Com $idade anos você é: adolescente\n";
} else if ($crianca) {
    echo "Com $idade anos você é: criança\n";
};
