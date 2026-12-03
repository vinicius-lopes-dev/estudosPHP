<?php
/*
 * Gabarito — Exercício 14: Três Tentativas de Senha
 * Nível 3 — Intermediário
 */

$senhaCorreta = 'coude123';
$tentativas = 1;
$senha = trim(readline("Senha: "));

while ($senha != $senhaCorreta && $tentativas < 3) {
    $restam = 3 - $tentativas;
    echo "Senha incorreta. Restam $restam tentativas.\n";
    $senha = trim(readline("Senha: "));
    $tentativas++;
}

if ($senha == $senhaCorreta) {
    echo "Acesso liberado!\n";
} else {
    echo "Conta bloqueada.\n";
}
