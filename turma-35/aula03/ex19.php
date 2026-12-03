<?php
/*
 * Exercício 19 — Ano Bissexto
 * Nível 4 — Desafio
 *
 * Enunciado:
 * Um ano é bissexto quando:
 *    - é divisível por 4 E NÃO é divisível por 100,
 *    - OU é divisível por 400.
 * (Exemplos: 2024 é bissexto, 1900 não é, 2000 é.)
 *
 * 1. Use readline() para pedir um ano.
 * 2. Crie variáveis booleanas auxiliares:
 *    $divisivelPor4, $divisivelPor100 e $divisivelPor400 (use % e ==).
 * 3. Monte a variável $bissexto combinando as auxiliares com && e ||.
 *    Dica: para representar o "NÃO", use o operador de negação: !$divisivelPor100.
 * 4. Exiba o resultado com var_dump($bissexto) e depois, com if/else,
 *    exiba "2024 é bissexto (fevereiro tem 29 dias)" ou
 *    "2023 não é bissexto (fevereiro tem 28 dias)".
 *
 * Restrições:
 * - Use apenas PHP básico (if/else, &&, ||, !, sem laços).
 */

// Escreva seu código abaixo:

$ano = (int) trim(readline("Digite o ano: "));

$divisivelPor4 = ($ano % 4) == 0;
$naoDivisivelPor100 = ($ano % 100) != 0;
$divisivelPor400 = ($ano % 400) == 0;

$bissexto = ($divisivelPor4 && $naoDivisivelPor100) || $divisivelPor400;

if ($bissexto) {
    echo "Ano Bissexto\n";
} else {
    echo "Ano não bissexto\n";
}
