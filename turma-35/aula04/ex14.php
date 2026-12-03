<?php
/*
 * Exercício 14 — Três Tentativas de Senha
 * Nível 3 — Intermediário
 *
 * Enunciado:
 * A senha correta é 'coude123'. A pessoa tem no máximo 3 tentativas.
 * 1. Use readline() e trim() para pedir a senha.
 * 2. Com while, peça de novo ENQUANTO a senha estiver errada E ainda houver
 *    tentativas (use &&).
 * 3. A cada erro, exiba "Senha incorreta. Restam X tentativas."
 * 4. No final, exiba "Acesso liberado!" ou "Conta bloqueada.".
 *
 * Exemplo (digitando abc, 123 e coude123):
 *   Senha: abc
 *   Senha incorreta. Restam 2 tentativas.
 *   Senha: 123
 *   Senha incorreta. Restam 1 tentativas.
 *   Senha: coude123
 *   Acesso liberado!
 *
 * Restrições:
 * - Use while (sem for, foreach e break).
 */

// Escreva seu código abaixo:

$senha = 'coude123';
$i = 3;

while ($i >= 1) {
    $senhaDigitada = readline("Senha: ");
    if ($senhaDigitada == $senha) {
        echo "Acesso liberado!";
        $i = 0;
    } else {
        $i--;
        $status = ($i != 0) ? "Senha incorreta. Restam $i tentativas!" : "Conta Bloqueada.";
    }
}
