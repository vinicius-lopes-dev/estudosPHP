<?php
/*
 * Exercício 20 — Adivinhe o Número
 * Bônus — Desafio
 *
 * Enunciado:
 * 1. Crie $secreto = 37 (depois, peça para um colega trocar o número).
 * 2. Peça um palpite com readline().
 * 3. ENQUANTO o palpite for diferente do secreto:
 *    - exiba "É maior!" ou "É menor!";
 *    - peça outro palpite e conte as tentativas.
 * 4. Quando acertar, exiba "Acertou em 4 tentativas!".
 *
 * Exemplo (digitando 50, 25, 40 e 37):
 *   Palpite: 50
 *   É menor!
 *   Palpite: 25
 *   É maior!
 *   Palpite: 40
 *   É menor!
 *   Palpite: 37
 *   Acertou em 4 tentativas!
 *
 * Restrições:
 * - Use while (sem for, foreach e break).
 */

// Escreva seu código abaixo:

$secreto = 37;
$palpite = 1;
$tentativas = 1;

while ($secreto != $palpite) {
    $palpite = (int)readline("Digite um palpite: ");
    if ($palpite == $secreto) {
        echo "Você acertou com $tentativas tentativa!";
    } else if ($palpite > $secreto) {
        echo "É menor!\n";
    }else {
        echo "É maior\n";
    }
    $tentativas++;
}
