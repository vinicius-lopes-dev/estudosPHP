<?php
/*
 * Exercício 07 — Caça ao Erro: Cadê o John?
 * Nível 2 — Básico
 *
 * Enunciado:
 * O mesmo caso da aula. O array ganhou dois nomes: um no fim ($nomes[])
 * e outro direto no índice 20.
 * 1. Rode o arquivo. Repare: aparece um aviso e o John NÃO aparece.
 * 2. Explique, num comentário:
 *    - quanto vale count($nomes)? E qual é o índice do John?
 *    - por que o for pediu um índice que não existe?
 * 3. Corrija trocando o for por um foreach.
 *
 * Saída esperada (depois de corrigir):
 *   Ana
 *   Beatriz
 *   Carlos
 *   Diogo
 *   Eduardo
 *   John
 *
 * Restrições:
 * - Use for e foreach (sem do-while, switch e break).
 */

$nomes = ['Ana', 'Beatriz', 'Carlos', 'Diogo'];
$nomes[] = 'Eduardo';
$nomes[20] = 'John';

foreach ($nomes as $nome) {
    echo $nome . "\n";
}

// Por que o John não aparece?
// o count faz a conta da quantidade de espaços preenchidos no vetor, e o for percorre pela posição baseado na iteração de $i
// como $i corre incrementando 1 + 1, chega em posições que não estão ocupadas, por isso o erro
// Escreva seu código abaixo:
