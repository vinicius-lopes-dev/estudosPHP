<?php
/*
 * Exercício 09 — Caça ao Erro: Um a Mais
 * Nível 2 — Básico
 *
 * Enunciado:
 * O código abaixo mostra as frutas da lista, mas no final aparece um aviso:
 *   Warning: Undefined array key 3
 * 1. Rode o arquivo e veja o aviso.
 * 2. Explique, num comentário, POR QUE ele aparece.
 *    Dica: quantas frutas existem? Qual é o índice da última?
 * 3. Corrija a condição do while.
 *
 * Saída esperada (depois de corrigir):
 *   Maçã
 *   Banana
 *   Uva
 *
 * Restrições:
 * - Use while (sem for, foreach e break).
 */

$frutas = ['Maçã', 'Banana', 'Uva'];
$i = 0;

while ($i < count($frutas)) {
    echo $frutas[$i] . "\n";
    $i++;
}

// Por que aparece o aviso?
// Aparece o aviso pois é tentado acessar o array na posição 3, mas ele não existe, vai de 0 a 2, para corrigir, basta por o < do que o <=
// Escreva seu código abaixo:
