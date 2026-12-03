<?php
/*
 * Gabarito — Exercício 22: Perfil do Usuário: Online, Singular e Plural
 * Bônus — Operador Ternário (Básico)
 */

$usuario   = 'Joaozinho';
$online    = true;
$mensagens = 1;
$idade     = 15;

$status        = $online ? 'Online' : 'Offline';
$textoMensagem = $mensagens == 1 ? "$mensagens nova mensagem" : "$mensagens novas mensagens";
$faixa         = $idade >= 18 ? 'maior de idade' : 'menor de idade';

echo "$usuario ($status)\n";
echo "Você tem $textoMensagem\n";
echo "$usuario é $faixa\n";
