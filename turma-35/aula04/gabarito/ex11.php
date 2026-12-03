<?php
/*
 * Gabarito — Exercício 11: Bilheteria do Cinema
 * Nível 3 — Intermediário
 */

$idades = [15, 34, 67, 22, 10];
$i = 0;
$total = 0;

while ($i < count($idades)) {
    $idade = $idades[$i];
    $pessoa = $i + 1;

    if ($idade < 18 || $idade >= 60) {
        $tipo = 'meia';
        $preco = 15;
    } else {
        $tipo = 'inteira';
        $preco = 30;
    }

    echo "Pessoa $pessoa ($idade anos): $tipo - R$ $preco\n";
    $total += $preco;
    $i++;
}

echo "Total: R$ $total\n";
