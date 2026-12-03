<?php
/*
 * Gabarito — Exercício 26: Antes de Sair de Casa: o Operador de Negação (!)
 * Bônus — Operador Ternário e Negação (Desafio)
 */

$portaTrancada = false;
$gasDesligado  = false;
$janelaFechada = false;
$estaChovendo  = true;

echo "Porta trancada: ";
var_dump($portaTrancada);
echo "Porta NÃO trancada: ";
var_dump(!$portaTrancada);

if (!$portaTrancada) {
    echo "Tranque a porta!\n";
}

if (!$gasDesligado) {
    echo "Desligue o gás!\n";
}

if (!$janelaFechada) {
    echo "Feche a janela!\n";
}

$casaSegura = $portaTrancada && $gasDesligado && $janelaFechada;

if (!$casaSegura) {
    echo "Ainda não dá para sair.\n";
} else {
    echo "Tudo certo, pode sair!\n";
}

$guardaChuva = !$estaChovendo ? 'Não precisa de guarda-chuva' : 'Leve o guarda-chuva';
echo "$guardaChuva\n";

echo "!\$portaTrancada && \$gasDesligado: ";
var_dump(!$portaTrancada && $gasDesligado);
echo "!(\$portaTrancada && \$gasDesligado): ";
var_dump(!($portaTrancada && $gasDesligado));

/*
 * Pegadinha: o ! vale só para o que está logo à direita dele.
 * - !$portaTrancada && $gasDesligado
 *   → (NÃO trancada) E (gás desligado) → true && false = false
 * - !($portaTrancada && $gasDesligado)
 *   → NÃO (trancada E gás desligado)   → !(false && false) = !false = true
 * Os parênteses mudam a pergunta: na primeira, o ! nega só a porta;
 * na segunda, nega o resultado inteiro do &&.
 */
