<?php
/*
 * Exercício 22 — Perfil do Usuário: Online, Singular e Plural
 * Bônus — Operador Ternário (Básico)
 *
 * Enunciado:
 * 1. Crie as variáveis:
 *    $usuario = 'Joaozinho', $online = true, $mensagens = 1 e $idade = 15.
 * 2. Usando ternários, crie:
 *    - $status       → 'Online' ou 'Offline';
 *    - $textoMensagem → '1 nova mensagem' (singular) quando $mensagens == 1,
 *                       ou '5 novas mensagens' (plural) nos outros casos;
 *    - $faixa        → 'maior de idade' ou 'menor de idade'.
 * 3. Exiba o perfil, por exemplo:
 *       Joaozinho (Online)
 *       Você tem 1 nova mensagem
 *       Joaozinho é menor de idade
 * 4. Teste com $mensagens = 5 e $online = false.
 *
 * Restrições:
 * - Use o operador ternário (sem if/else e sem laços).
 */

// Escreva seu código abaixo:
$usuario = "Joaozinho";
$idade = 18;
$mensagem = 5;
$online = false;

$status = $online ? "Online" : "Offline";
$textoMensagem = $mensagem < 1 ? "1 nova mensagem" : "$mensagem novas mensagens";
$faixa = $idade >= 18 ? "$usuario é maior de idade" : "$usuario é menor de idade";

echo "$usuario ({$status})\nVocê tem {$textoMensagem}\n$faixa\n";