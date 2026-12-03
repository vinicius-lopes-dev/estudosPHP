<?php
/*
 * Exercício 13 — Cadastro de Empresa com Sub-arrays Aninhados
 * Nível 3 — Intermediário
 *
 * Enunciado:
 * 1. Crie um array associativo $empresa contendo:
 *    - 'razao_social' => 'Tech Brasil Ltda'
 *    - 'cnpj' => '12.345.678/0001-90'
 *    - 'endereco' => array associativo com 'cidade' => 'Belo Horizonte' e 'uf' => 'MG'
 *    - 'telefones' => array indexado com '(31) 3333-1000' e '(31) 99999-2000'
 * 2. Adicione um terceiro telefone '(31) 98888-3000' dentro de $empresa['telefones'].
 * 3. Exiba a razão social, a cidade/UF, o último telefone adicionado e a
 *    quantidade total de telefones cadastrados usando count($empresa['telefones']).
 *
 * Restrições:
 * - Use apenas PHP básico (sem laços e sem condicionais).
 */

// Escreva seu código abaixo:
$empresa = [
    "razao_social" => "Tech Brasil LTDA",
    "cnpj" => "12.345.678/0001-90",
    "endereco" => [
        "cidade" => "Belo Horizonte",
        "uf" => "MG"
    ],
    "telefones" => [
        "tel1" => "(31) 98888-3000",
        "tel2" => "(31) 99999-2000"
    ]
];

$empresa['telefones']['tel3'] = "(31) 98888-3000";

echo 'Razão Social: ' . $empresa['razao_social'] . "\n";
echo 'Cidade: ' . $empresa['endereco']['cidade'] . '/' . $empresa['endereco']['uf'] . "\n";
echo 'Telefone: ' . $empresa['telefones']['tel3'] . "\n";
echo 'Total de telefones: ' . count($empresa['telefones']);