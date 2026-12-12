<?php
/*
 * Exercício 06 — Caça ao Erro: O Ponto e Vírgula Fantasma
 * Nível 2 — Básico
 *
 * Enunciado:
 * O código abaixo deveria exibir "Volta 1" até "Volta 5", mas mostra
 * só uma linha, e com o número errado.
 * 1. Rode o arquivo e veja a saída.
 * 2. Explique, num comentário, POR QUE isso acontece.
 *    Dica: olhe o que vem logo depois do parêntese do for.
 * 3. Corrija o código.
 *
 * Saída esperada (depois de corrigir):
 *   Volta 1
 *   Volta 2
 *   Volta 3
 *   Volta 4
 *   Volta 5
 *
 * Restrições:
 * - Use for e foreach (sem do-while, switch e break).
 */

for ($i = 1; $i <= 5; $i++) {
    echo "Volta $i\n";
}

// Por que só aparece uma linha?
// o for iniciar e finaliza em realizar nenhuma ação além de icrementar o $i a correção é
// Escreva seu código abaixo:
