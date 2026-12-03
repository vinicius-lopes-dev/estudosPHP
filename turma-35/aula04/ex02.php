<?php
/*
 * Exercício 02 — Revisão: Nota e Conceito
 * Nível 1 — Iniciante
 *
 * Enunciado:
 * A escola converte a nota em conceito:
 *    - 9 ou mais → A      - 7 ou mais → B
 *    - 5 ou mais → C      - abaixo de 5 → D
 * 1. Crie $aluno = 'Rafael' e $nota = 7.5.
 * 2. Use if / else if / else para descobrir o conceito.
 * 3. Exiba "Rafael tirou 7.5: conceito B".
 *
 * Pegadinha: a ordem dos if importa. O que acontece se o teste de >= 5
 * vier antes do teste de >= 9? Responda num comentário.
    * Ele vai cair no primeira veirificação, pois a nota vai ser maior ou igual a cinto, para evitar isso, sempre verificamos
    * Maior valor e se ele não se encaixa, vamos abaixando o nível até chegar no valor desejado.
 * Restrições:
 * - Use apenas PHP básico (if/else, sem laços).
 */

// Escreva seu código abaixo:

$aluno = "Rafael";
$nota = (float)4.9;

if ($nota >= 9.0) {
    $conceito = "A";
} else if ($nota >= 7.0) {
    $conceito = "B";
} else if ($nota >= 5.0) {
    $conceito = "C";
} else if ($nota < 5.0) {
    $conceito = "D";
}

echo "Rafael tem nota conceito $conceito";
