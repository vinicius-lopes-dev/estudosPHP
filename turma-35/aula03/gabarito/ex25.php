<?php
/*
 * Gabarito — Exercício 25: Ternário Encadeado: Clima do Dia
 * Bônus — Operador Ternário (Desafio)
 */

$temperatura = readline("Temperatura do dia: ");

$clima = $temperatura >= 30 ? 'quente' : ($temperatura >= 20 ? 'agradável' : 'frio');

$dica = $clima == 'frio' ? 'Leve uma blusa!' : 'Não precisa de blusa.';

echo "Com $temperatura graus o dia está $clima. $dica\n";

/*
 * Reflexão: com muitas faixas, o ternário encadeado fica difícil de ler
 * (vários parênteses aninhados). Nesses casos, if / else if / else deixa o
 * código mais claro. O ternário brilha quando a escolha é entre DOIS valores.
 */
