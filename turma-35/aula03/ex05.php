<?php
/*
 * Exercício 05 — Conversando com o Usuário: readline() e trim()
 * Nível 1 — Iniciante
 *
 * Enunciado:
 * 1. Use readline() para perguntar o nome do usuário e guarde em $nome.
 * 2. Use trim() para remover os espaços que o usuário possa ter digitado
 *    antes ou depois do nome.
 * 3. Use readline() para perguntar a idade do usuário e guarde em $idade.
 * 4. Exiba "Olá, <nome>!" usando interpolação.
 * 5. Usando if/else, exiba "<nome>, você é maior de idade" ou
 *    "<nome>, você é menor de idade".
 *
 * Dica: para testar, rode no terminal:
 *   php aula03/ex05.php
 *
 * Restrições:
 * - Use apenas PHP básico (if/else, sem laços).
 */

// Escreva seu código abaixo:

$nome = readline("Digite seu nome: ");
$nomeFormatado = trim($nome);

$idade = readline("Digite sua idade: ");

echo 'Olá, '. $nomeFormatado . '!' . "\n";

if ($idade >= 18) {
    echo $nomeFormatado . ', você é maior de idade';
}else {
    echo $nomeFormatado . 'você é menor de idade';
}