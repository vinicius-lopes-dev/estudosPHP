<?php

$alunos = [
    [
        "nome" => "Vinícius",
        "nota" => 8
    ],
    [
        "nome" => "Juca",
        "nota" => 10
    ]
];

echo "O nome do primeiro aluno é: " . $alunos[0]["nome"] . "\n";
$somaNotas = ($alunos[0]["nota"] + $alunos[1]["nota"]) / 2;
echo "A média das notas dos alunos é: $somaNotas";
