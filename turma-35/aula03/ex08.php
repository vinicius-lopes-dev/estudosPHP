<?php
/*
 * Exercício 08 — Login Simples
 * Nível 2 — Básico
 *
 * Enunciado:
 * 1. Crie as variáveis $usuarioCadastrado = 'admin' e $senhaCadastrada = '1234'.
 * 2. Use readline() para pedir o usuário e a senha.
 * 3. Use trim() nos dois valores digitados (o usuário pode ter
 *    digitado espaços sem querer).
 * 4. O login só é válido se o usuário E a senha estiverem corretos (&&).
 * 5. Usando if/else, exiba "Bem-vindo, admin!" ou "Usuário ou senha inválidos".
 *
 * Restrições:
 * - Use apenas PHP básico (if/else, &&, sem laços).
 */

// Escreva seu código abaixo:

$usuarioCadastrado = 'admin';
$senhaCadastrada = '1234';

$usuario = trim(readline('Digite o usuário: '));
$senha = trim(readline('Digite a senha: '));


if (($usuario == $usuarioCadastrado) && ($senha == $senhaCadastrada)) {
    echo "Bem-vindo, {$usuario}!";
} else {
    echo 'Usuário ou senha inválidos!';
}
