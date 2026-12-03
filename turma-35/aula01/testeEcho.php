<?php

$produto = "Teclado";
$preco = 149.90;
$cidade = "Feira de Santana-BA";

//echo 'O produto '.$produto.' custa R$ '.$preco;
//echo "\nO produto $produto custa R$ $preco";
/*
echo "Eu moro em $cidade\n"; // Aspas duplas é possível concatenar direto no texto, o resultado é exibido conforme é montado
echo 'Eu moro em $cidade\n'; // Aspas simples é tudo texto, não tem tratativa para variavel, necessário concatenar utilizando ponto
echo "Eu moro em {$cidade}!\n"; // Outra forma de imprimir a variavel;
echo 'Eu moro em ' . $cidade . "\n"; // forma correta de concatenar em aspas simples.
/*
Eu moro em Feira de Santana-BA
Eu moro em $cidade\nEu moro em Feira de Santana-BA!
Eu moro em Feira de Santana-BA

$usuario = ['nome' => 'Ana', 'idade' => 22];

echo $usuario['nome'] . ' tem ' . $usuario['idade'] . ' anos.';
*/

echo "Ele disse: \"It's PHP!\" e custou \$5";