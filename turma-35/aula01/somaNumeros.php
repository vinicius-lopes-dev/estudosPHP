<?php

$numeros = [10, 20, 30];

foreach ($numeros as $numero) {
    echo "$numero\n";
};

$numeros[0] += 5;
$numeros[1] *= 2;

foreach ($numeros as $numero){
    echo "$numero\n";
};

$soma = $numeros[0] + $numeros[1] + $numeros[2];
echo $soma;
