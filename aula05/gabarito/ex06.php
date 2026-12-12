<?php
/*
 * Gabarito — Exercício 06: Caça ao Erro: O Ponto e Vírgula Fantasma
 * Nível 2 — Básico
 */

for ($i = 1; $i <= 5; $i++) {
    echo "Volta $i\n";
}

// O ponto e vírgula logo depois do parêntese fecha o for ali mesmo: ele roda
// 5 vezes sem fazer nada. As chaves viram um bloco solto, que roda uma vez só,
// com o $i já valendo 6. No for, o ; vai DENTRO do parêntese, nunca depois.
