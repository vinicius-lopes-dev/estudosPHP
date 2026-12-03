<?php
/*
 * Exercício 07 — Entrada no Cinema
 * Nível 2 — Básico
 *
 * Enunciado:
 * O filme tem classificação de 16 anos. Uma pessoa pode entrar se tiver
 * 16 anos ou mais OU se estiver acompanhada dos pais.
 *
 * 1. Crie $idade = 14 e $acompanhadoDosPais = true.
 * 2. Crie $podeEntrar usando o operador ||.
 * 3. Exiba o valor de $podeEntrar com var_dump().
 * 4. Usando if/else, exiba "Entrada liberada" ou "Entrada negada".
 * 5. Teste com: idade 14 sem os pais, idade 17 sem os pais e idade 16 com os pais.
 *
 * Restrições:
 * - Use apenas PHP básico (if/else, ||, sem laços).
 */

// Escreva seu código abaixo:

$idade =15;
$acompanhadoDosPais = false;
$podeEntrar = ($idade >= 16) || $acompanhadoDosPais;

#var_dump($podeEntrar);

if ($podeEntrar) {
    echo "Pode entrar!";
}else{
    echo "Não pode entrar!";
}
