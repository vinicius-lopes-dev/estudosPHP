<?php
/*
 * Exercício 03 — Alterando Valores em Posições Específicas
 * Nível 1 — Iniciante
 *
 * Enunciado:
 * 1. Crie um array indexado $cidades com 4 cidades:
 *    'São Paulo', 'Curitiba', 'Salvador', 'Manaus'.
 * 2. Exiba o array original com print_r($cidades).
 * 3. Substitua a segunda cidade (índice 1) por 'Florianópolis' e a quarta
 *    cidade (índice 3) por 'Belém'.
 * 4. Exiba o array atualizado com print_r($cidades).
 *
 * Restrições:
 * - Use apenas PHP básico (sem laços e sem condicionais).
 */

// Escreva seu código abaixo:
$cidades = ['São Paulo', 'Curitiba', 'Salvador', 'Manaus']; 
print_r($cidades);
echo "\n";
$cidades[1] = 'Florianópolis';
$cidades[3] = 'Belém';
print_r($cidades);