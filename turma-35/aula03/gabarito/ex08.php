<?php
/*
 * Gabarito — Exercício 08: Login Simples
 * Nível 2 — Básico
 */

$usuarioCadastrado = 'admin';
$senhaCadastrada   = '1234';

$usuario = trim(readline("Usuário: "));
$senha   = trim(readline("Senha: "));

$loginValido = $usuario == $usuarioCadastrado && $senha == $senhaCadastrada;

if ($loginValido) {
    echo "Bem-vindo, $usuario!\n";
} else {
    echo "Usuário ou senha inválidos\n";
}
