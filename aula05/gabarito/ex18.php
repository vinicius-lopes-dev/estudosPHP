<?php
/*
 * Gabarito — Exercício 18: A Playlist de Trás para Frente
 * Bônus — Básico
 */

$musicas = ['Abertura', 'Café Forte', 'Estrada Velha', 'Domingo de Sol', 'Faixa Bônus'];

for ($i = count($musicas) - 1; $i >= 0; $i--) {
    $posicao = $i + 1;
    echo "$posicao. $musicas[$i]\n";
}
