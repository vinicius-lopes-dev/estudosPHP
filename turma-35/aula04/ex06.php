<?php
/*
 * Exercício 06 — Só os Pares
 * Nível 2 — Básico
 *
 * Enunciado:
 * 1. Com while, percorra os números de 0 a 20.
 * 2. Usando if e o operador %, exiba só os números PARES.
 * 3. Desafio extra: faça de novo SEM if, somando 2 no contador a cada volta.
 *
 * Saída esperada:
 *   0 2 4 6 8 10 12 14 16 18 20
 *
 * Restrições:
 * - Use while (sem for, foreach e break).
 */

// Escreva seu código abaixo:

$numero = 0;

while ($numero <= 20) {
    if ($numero % 2 == 0) {
        echo "$numero\n";
    }
    $numero++;
}

$numero = 0;

while ($numero <= 20) {
    echo "$numero\n";
    $numero += 2;
}
