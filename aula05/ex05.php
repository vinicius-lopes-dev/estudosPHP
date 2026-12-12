<?php
/*
 * Exercício 05 — Primeiro foreach: Cada Fruta
 * Nível 1 — Iniciante
 *
 * Enunciado:
 * 1. Com foreach, percorra o array $frutas abaixo e exiba
 *    "Eu gosto de <fruta>" para cada item.
 * 2. Use o nome no SINGULAR para cada item: foreach ($frutas as $fruta).
 *
 * Saída esperada:
 *   Eu gosto de Manga
 *   Eu gosto de Caju
 *   Eu gosto de Acerola
 *   Eu gosto de Pitanga
 *
 * Restrições:
 * - Use for e foreach (sem do-while, switch e break).
 */

$frutas = ['Manga', 'Caju', 'Acerola', 'Pitanga'];

// Escreva seu código abaixo:

foreach ($frutas as $fruta) {
    echo "Eu gosto de $fruta\n";
}
