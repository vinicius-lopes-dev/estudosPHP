<?php
/*
 * Exercício 07 — Primeiro Array Associativo: Ficha de Aluno
 * Nível 2 — Básico
 *
 * Enunciado:
 * 1. Crie um array associativo chamado $aluno contendo as chaves:
 *    - 'nome'   (ex.: 'Mariana')
 *    - 'idade'  (ex.: 19)
 *    - 'curso'  (ex.: 'Desenvolvimento Web')
 *    - 'cidade' (ex.: 'Recife')
 * 2. Exiba uma frase completa apresentando os dados do aluno usando as chaves do array.
 *    Exemplo de saída:
 *    "Mariana tem 19 anos, mora em Recife e cursa Desenvolvimento Web."
 *
 * Restrições:
 * - Use apenas PHP básico (sem laços e sem condicionais).
 */

// Escreva seu código abaixo:
$alunos = [
    "nome" => "Vinicius",
    "idade" => 28,
    "curso" => "Desenvolvimento Web",
    "cidade" => "Feira de Santana"
];

echo $alunos['nome'] . ' tem ' . $alunos['idade'] . ' anos, mora em ' . $alunos['cidade'] . ' e cursa ' . $alunos['curso'] .'.';
