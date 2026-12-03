<?php
/*
 * Exercício 08 — Atualizando e Adicionando Chaves em um Produto
 * Nível 2 — Básico
 *
 * Enunciado:
 * 1. Crie um array associativo $produto com:
 *    - 'nome' => 'Teclado Mecânico'
 *    - 'preco' => 250.00
 *    - 'estoque' => 12
 * 2. Aplique um desconto de R$ 15,00 subtraindo 15 do valor atual de $produto['preco'].
 * 3. Registre a chegada de novas unidades somando 10 ao valor atual de $produto['estoque'].
 * 4. Adicione uma nova chave 'categoria' com o valor 'Periféricos'.
 * 5. Exiba o array atualizado com print_r($produto).
 *
 * Restrições:
 * - Use apenas PHP básico (sem laços e sem condicionais).
 */

// Escreva seu código abaixo:
$produto = [
    "nome" => "Teclado Mecânico",
    "preco" => 250.0,
    "estoque" => 12
];
$produto['preco'] = $produto['preco'] - 15;
$produto['estoque'] = $produto['estoque'] + 10;
$produto['categoria'] = 'Perifericos';
print_r($produto);
