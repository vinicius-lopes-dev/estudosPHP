<?php
/*
 * Exercício 01 — Revisão: O Maior de Dois Números
 * Nível 1 — Iniciante
 *
 * Enunciado:
 * 1. Crie as variáveis $a = 12 e $b = 30.
 * 2. Usando if / else if / else, exiba:
 *    - "O maior é <a>" se $a for maior;
 *    - "O maior é <b>" se $b for maior;
 *    - "Os dois são iguais" se forem iguais.
 * 3. Teste trocando os valores (ex.: 30 e 12, 7 e 7).
 *
 * Saída esperada (com 12 e 30):
 *   O maior é 30
 *
 * Restrições:
 * - Use apenas PHP básico (if/else, sem laços).
 */

// Escreva seu código abaixo:

$a = 7;
$b = 7;

if ($a > $b) {
    echo "O maior é $a";
} else if ($a < $b) {
    echo "O maior é $b";
}else{
    echo "$a e $b são iguais";
}