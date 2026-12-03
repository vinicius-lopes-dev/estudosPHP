<?php
/*
 * Exercício 15 — Lista de Compras até Digitar fim
 * Nível 4 — Desafio
 *
 * Enunciado:
 * Agora a lista é montada pelo usuário: não dá para saber quantos itens serão.
 * 1. Pergunte "Produto (fim para terminar): " com readline() e trim().
 * 2. ENQUANTO o produto for diferente de 'fim', guarde no array $lista
 *    ($lista[] = $produto;) e pergunte o próximo.
 * 3. No final:
 *    - se a lista estiver vazia, exiba "Lista vazia.";
 *    - senão, exiba cada item numerado (outro while) e o total.
 *
 * Dica: pergunte o PRIMEIRO produto antes do laço e o PRÓXIMO no fim do laço.
 * Sem a pergunta dentro do laço, o produto nunca muda: laço infinito.
 *
 * Exemplo (digitando Arroz, Café, Leite e fim):
 *   1. Arroz
 *   2. Café
 *   3. Leite
 *   Você vai comprar 3 itens.
 *
 * Restrições:
 * - Use while (sem for, foreach e break).
 */

// Escreva seu código abaixo:

$lista= [];
$produto = "";
$i = 0;

while ($produto != "fim") {
    $produto =  trim(readline("Digite um item para por na sua lista / fim para sair: "));
    if ($produto != "fim") {
        array_push($lista, $produto);
        $i++;
    } else {
        $i = 0;
        echo "\nLista: \n----------------\n";

        while ($i < count($lista)) {
            echo $lista[$i] . "\n";
            $i++;
        }
    }
}

echo "Você vai comprar " . count($lista) . " itens";
