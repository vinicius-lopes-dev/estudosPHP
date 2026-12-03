<?php
/*
 * Exercício 02 — Primeiro if: Verificando a Habilitação
 * Nível 1 — Iniciante
 *
 * Enunciado:
 * 1. Crie as variáveis $nome = 'Carla', $idade = 19 e $habilitado = true.
 * 2. Usando um if, exiba "Carla é maior de idade" somente se a idade
 *    for maior ou igual a 18.
 * 3. Usando outro if, exiba "Carla pode dirigir" somente se $habilitado
 *    for verdadeiro.
 * 4. Use interpolação de variáveis nas mensagens (ex.: "$nome é maior de idade").
 * 5. Depois, troque $habilitado para false e execute de novo para ver
 *    a segunda mensagem desaparecer.
 *
 * Restrições:
 * - Use apenas PHP básico (somente if, sem else e sem laços).
 */

// Escreva seu código abaixo:
$nome = 'Carla';
$idade = 19;
$habilitado = false;

if ($idade >=18){
    echo "$nome é maior de idade\n";
};
if ($habilitado == true){
    echo "$nome pode dirigir!";
}