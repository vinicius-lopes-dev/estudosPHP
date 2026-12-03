<?php
/*
 * Gabarito — Exercício 09: Caça ao Erro: Um a Mais
 * Nível 2 — Básico
 */

$frutas = ['Maçã', 'Banana', 'Uva'];
$i = 0;

while ($i < count($frutas)) {
    echo $frutas[$i] . "\n";
    $i++;
}

// count($frutas) é 3, mas os índices são 0, 1 e 2. Com <=, o laço também roda
// com $i = 3, e $frutas[3] não existe. O certo é < (menor que).
