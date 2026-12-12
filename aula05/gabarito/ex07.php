<?php
/*
 * Gabarito — Exercício 07: Caça ao Erro: Cadê o John?
 * Nível 2 — Básico
 */

$nomes = ['Ana', 'Beatriz', 'Carlos', 'Diogo'];
$nomes[] = 'Eduardo';
$nomes[20] = 'John';

foreach ($nomes as $nome) {
    echo $nome . "\n";
}

// count($nomes) é 6, então o for vai de 0 a 5. Os índices são 0, 1, 2, 3, 4 e 20:
// o índice 5 não existe (daí o aviso "Undefined array key 5") e o 20 nunca é
// alcançado. O foreach não depende do índice nem do count: passa por todos os itens.
