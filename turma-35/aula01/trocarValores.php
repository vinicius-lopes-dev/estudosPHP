<?php

$a = "Maçã";
echo "A é $a\n";
$b = "Banana";
echo "B é $b\n";
$aux = $a;
$a = $b;
echo "A é $a\n";
$b = $aux;
echo "B é $b\n";

[$a, $b] = [$b, $a];
echo "\nTeste sem AUX\nA é $a\n";
echo "B é $b\n";