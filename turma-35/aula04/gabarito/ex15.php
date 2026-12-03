<?php
/*
 * Gabarito — Exercício 15: Lista de Compras até Digitar fim
 * Nível 4 — Desafio
 */

$lista = [];
$produto = trim(readline("Produto (fim para terminar): "));

while ($produto != 'fim') {
    $lista[] = $produto;
    $produto = trim(readline("Produto (fim para terminar): "));
}

if (count($lista) == 0) {
    echo "Lista vazia.\n";
} else {
    $i = 0;
    while ($i < count($lista)) {
        $numero = $i + 1;
        echo "$numero. $lista[$i]\n";
        $i++;
    }
    $total = count($lista);
    echo "Você vai comprar $total itens.\n";
}
