<?php
/*
 * Gabarito — Exercício 13: A Maior Temperatura da Semana
 * Nível 3 — Intermediário
 */

$temperaturas = [28, 31, 25, 34, 21, 29, 30];
$maior = $temperaturas[0];
$menor = $temperaturas[0];
$i = 1;

while ($i < count($temperaturas)) {
    if ($temperaturas[$i] > $maior) {
        $maior = $temperaturas[$i];
    }
    if ($temperaturas[$i] < $menor) {
        $menor = $temperaturas[$i];
    }
    $i++;
}

echo "Maior: " . $maior . "°C\n";
echo "Menor: " . $menor . "°C\n";
