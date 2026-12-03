<?php
/*
 * Exercício 25 — Ternário Encadeado: Clima do Dia
 * Bônus — Operador Ternário (Desafio)
 *
 * Enunciado:
 * 1. Use readline() para pedir a temperatura do dia.
 * 2. Usando ternários ENCADEADOS, guarde em $clima:
 *    - 30 graus ou mais  → 'quente'
 *    - 20 graus ou mais  → 'agradável'
 *    - abaixo disso      → 'frio'
 *    ATENÇÃO: no PHP 8, encadear ternários SEM parênteses gera erro fatal.
 *    Você precisa agrupar o segundo ternário com parênteses:
 *       $x = cond1 ? 'a' : (cond2 ? 'b' : 'c');
 * 3. Use mais um ternário para guardar em $dica:
 *    'Leve uma blusa!' se estiver frio, ou 'Não precisa de blusa.' caso contrário.
 * 4. Exiba: "Com 18 graus o dia está frio. Leve uma blusa!"
 * 5. Reflexão (responda em um comentário): com 4 ou 5 faixas de temperatura,
 *    você continuaria usando ternário ou voltaria para if / else if? Por quê?
 *  Ternário é bom para condições pequenas, onde testar um ou outro valor se torna rápido, mas quando se testa vários valores,
 * a sintaxe do If se torna mais limpa na leitura.
 * Restrições:
 * - Use o operador ternário (sem if/else e sem laços).
 */

// Escreva seu código abaixo:
$temperatura = trim(readline("Digite a temperadura do dia: "));

$clima = $temperatura >= 30 ? "Quente" : ($temperatura >= 20 ? "Agradável" : "Frio");
$dica = $clima == "Frio" ? "Leve uma blusa!" : "Não precisa de blusa";
$frase = "Com $temperatura graus, o dia está $clima, $dica!";
echo $frase;