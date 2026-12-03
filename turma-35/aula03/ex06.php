<?php
/*
 * Exercício 06 — Mariazinha Pode Sair?
 * Nível 2 — Básico
 *
 * Enunciado:
 * A mãe de Mariazinha combinou: ela só pode sair se fizer o dever de casa
 * E lavar a louça, OU se tirar nota boa na prova.
 *
 * 1. Crie $nome = 'Mariazinha' e as variáveis booleanas:
 *    $fezDever = true, $lavouLouca = false, $tirouNotaBoa = true.
 * 2. Crie $podeSair combinando as regras com && e || (use parênteses!).
 * 3. Para cada tarefa verdadeira, exiba uma mensagem usando um if separado
 *    (ex.: "Mariazinha fez o dever").
 * 4. No final, use if/else para exibir "Mariazinha pode sair!" ou
 *    "Mariazinha não pode sair.".
 * 5. Teste combinações diferentes dos três booleanos e confira o resultado.
 *
 * Restrições:
 * - Use apenas PHP básico (if/else, &&, ||, sem laços).
 */

// Escreva seu código abaixo:

$nome = 'Mariazinha';
$fezDever = true;
$lavouLouca = false;
$tirouNotaBoa = true;

$podeSair = ($fezDever && $lavouLouca) || $tirouNotaBoa;

if ($fezDever) {
    echo "$nome fez o dever!\n";
} else {
    echo "$nome não fez o dever!\n";
};

if ($lavouLouca) {
    echo "$nome lavou a louça!\n";
} else {
    echo "$nome não lavou a louça\n";
}

if ($tirouNotaBoa) {
    echo "$nome tirou nota boa!\n";
} else {
    echo "$nome não tirou boa noa!\n";
}

if ($podeSair) {
    echo "\n$nome pode sair!\n";
} else {
    echo "\n$nome não pode sair!\n";
}
