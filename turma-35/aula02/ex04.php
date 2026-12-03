<?php
/*
 * Exercício 04 — Removendo Elementos e Observando os Índices
 * Nível 1 — Iniciante
 *
 * Enunciado:
 * 1. Crie um array $tarefas com 5 atividades do dia:
 *    'Acordar cedo', 'Tomar café', 'Assistir TV', 'Estudar PHP', 'Fazer exercícios'.
 * 2. Remova a atividade 'Assistir TV' (índice 2) utilizando unset($tarefas[2]).
 * 3. Exiba a nova quantidade de tarefas usando count($tarefas).
 * 4. Exiba o array resultante com print_r($tarefas) e observe que os índices
 *    restantes continuam sendo 0, 1, 3 e 4.
 *
 * Restrições:
 * - Use apenas PHP básico (sem laços e sem condicionais).
 */

// Escreva seu código abaixo:
$tarefas = ['Acordar cedo', 'Tomar café', 'Assistir TV', 'Estudar PHP', 'Fazer exercícios'];
unset($tarefas[2]);
count($tarefas);
echo "\n";
print_r($tarefas);
