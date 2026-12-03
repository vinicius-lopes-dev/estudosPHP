<?php
/*
 * Gabarito — Exercício 20: Adivinhe o Número
 * Bônus — Desafio
 */

$secreto = 37;
$tentativas = 1;
$palpite = trim(readline("Palpite: "));

while ($palpite != $secreto) {
    if ($secreto > $palpite) {
        echo "É maior!\n";
    } else {
        echo "É menor!\n";
    }
    $palpite = trim(readline("Palpite: "));
    $tentativas++;
}

echo "Acertou em $tentativas tentativas!\n";
