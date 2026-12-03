<?php
/*
 * Gabarito — Exercício 05: Conversando com o Usuário: readline() e trim()
 * Nível 1 — Iniciante
 */

$nome = readline("Qual é o seu nome? ");
$nome = trim($nome);

$idade = readline("Qual é a sua idade? ");

echo "Olá, $nome!\n";

if ($idade >= 18) {
    echo "$nome, você é maior de idade\n";
} else {
    echo "$nome, você é menor de idade\n";
}
