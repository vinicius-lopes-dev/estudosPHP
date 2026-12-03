<?php

$turma = [
    "nome" => "Vinícius",
    "idade" => 28,
    "curso" => "Desenvolvimento Full Stack PHP"
];

$turma["idade"] = 29;
$turma["email"] = "vinny.lopes@live.com";
echo "Nome: $turma[nome]\nIdade: $turma[idade]\nCurso: $turma[curso]\nEmail: $turma[email]";