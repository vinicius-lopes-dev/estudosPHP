<?php

function media($a, $b, $c)
{

    $media = ($a + $b + $c) / 3;
    return $media;
};

$entrada = readline("Digite as três notas: ");
[$a, $b, $c] = explode(" ", $entrada);
$nota = media($a, $b, $c);
echo "A média é: $nota";