<?php
/*
 * Exercício 05 — Caça ao Erro: O Laço que Nunca Para
 * Nível 1 — Iniciante
 *
 * Enunciado:
 * O código abaixo deveria exibir "Volta 1" até "Volta 5", mas não para nunca.
 * 1. Rode o arquivo e veja o que acontece. Para parar: Ctrl + C.
 * 2. Explique, num comentário, POR QUE o laço não para.
 * 3. Corrija o código.
 * 
 * Ele entra no loop de ser menor ou igual a 5, porém, não existe um incremento para que a cada execução ele aumente e chegue em 5
 * por isso o loop, ele vai executar infinitamente pq nunca vai chegar em 5
 *
 * Saída esperada (depois de corrigir):
 *   Volta 1
 *   Volta 2
 *   Volta 3
 *   Volta 4
 *   Volta 5
 *
 * Restrições:
 * - Use while (sem for, foreach e break).
 */

$volta = 1;

while ($volta <= 5) {
    echo "Volta $volta\n";
    $volta++;
}

// Por que não para?
/* Ele entra no loop de ser menor ou igual a 5, porém, não existe um incremento para que a cada execução ele aumente e chegue em 5
 * por isso o loop, ele vai executar infinitamente pq nunca vai chegar em 5
// Escreva seu código abaixo:
