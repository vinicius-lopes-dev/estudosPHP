<?php

function convertTemper($fahrenheit)
{
    echo "Conversion Fahrenheit to Celsius\n";
    $celsius = ($fahrenheit - 32) * 5 / 9;
    return $celsius;
}

$temperatura = readline("Digite a temperatura em Fahrenheit: ");
$resultado = convertTemper($temperatura);
echo "$resultado Cº";