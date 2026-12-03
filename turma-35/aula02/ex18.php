<?php
/*
 * Exercício 18 — Folha de Pagamento Simplificada
 * Nível 4 — Desafio
 *
 * Enunciado:
 * Dado o array $funcionarios com 2 colaboradores:
 * 1. Para cada colaborador, calcule e adicione no próprio array dele:
 *    - 'total_beneficios': soma de 'vale_transporte' + 'vale_refeicao'
 *    - 'desconto_inss': 8% do 'salario_base' (salario_base * 0.08)
 *    - 'salario_liquido': salario_base + total_beneficios - desconto_inss
 * 2. Calcule o desembolso total da empresa somando os salários líquidos dos 2 colaboradores.
 * 3. Exiba o resumo do contracheque de cada colaborador e o total da folha.
 *
 * Restrições:
 * - Use apenas PHP básico (sem laços e sem condicionais).
 */

$funcionarios = [
    [
        'nome' => 'Lucas Andrade',
        'cargo' => 'Assistente de TI',
        'salario_base' => 2500.00,
        'beneficios' => [
            'vale_transporte' => 220.00,
            'vale_refeicao' => 480.00
        ]
    ],
    [
        'nome' => 'Fernanda Lima',
        'cargo' => 'Analista Júnior',
        'salario_base' => 3500.00,
        'beneficios' => [
            'vale_transporte' => 180.00,
            'vale_refeicao' => 520.00
        ]
    ]
];

// Escreva seu código abaixo:
/*
* 1. Para cada colaborador, calcule e adicione no próprio array dele:
 *    - 'total_beneficios': soma de 'vale_transporte' + 'vale_refeicao'
 *    - 'desconto_inss': 8% do 'salario_base' (salario_base * 0.08)
 *    - 'salario_liquido': salario_base + total_beneficios - desconto_inss
*/
$funcionarios[0]['totalBeneficios'] = $funcionarios[0]['beneficios']['vale_transporte'] +  $funcionarios[0]['beneficios']['vale_refeicao'];
$funcionarios[0]['descontoINSS'] = $funcionarios[0]['salario_base'] * 0.08;
$funcionarios[0]['salarioLiquido'] = $funcionarios[0]['salario_base'] + $funcionarios[0]['totalBeneficios'] - $funcionarios[0]['descontoINSS'];

$funcionarios[1]['totalBeneficios'] = $funcionarios[1]['beneficios']['vale_transporte'] +  $funcionarios[1]['beneficios']['vale_refeicao'];
$funcionarios[1]['descontoINSS'] = $funcionarios[1]['salario_base'] * 0.08;
$funcionarios[1]['salarioLiquido'] = $funcionarios[1]['salario_base'] + $funcionarios[1]['totalBeneficios'] - $funcionarios[1]['descontoINSS'];


$custoTotal = $funcionarios[0]['salario_base'] + $funcionarios[0]['totalBeneficios'] + $funcionarios[1]['salario_base'] + $funcionarios[1]['totalBeneficios'];
$bruto0 = $funcionarios[0]['totalBeneficios'] + $funcionarios[0]['salario_base'];
$bruto1 = $funcionarios[1]['totalBeneficios'] + $funcionarios[1]['salario_base'];

echo "CUSTO TOTAL: R$ " . $custoTotal . "\n";
echo "========================================\n\n";

echo "----------- CONTRACHEQUE 1 -------------\n";
echo "NOME:          " . $funcionarios[0]["nome"] . "\n";
echo "CARGO:         " . $funcionarios[0]["cargo"] . "\n";
echo "SALARIO BASE:  R$ " . $funcionarios[0]['salario_base'] . "\n";
echo "BENEFICIOS:\n";
echo "  - Refeição:  R$ " . $funcionarios[0]['beneficios']['vale_refeicao'] . "\n";
echo "  - Transporte:R$ " . $funcionarios[0]['beneficios']['vale_transporte'] . "\n";
echo "DESCONTOS:\n";
echo "  - INSS:      R$ " . $funcionarios[0]['descontoINSS'] . "\n";
echo "SALARIO BRUTO: R$ " . $bruto0 . "\n";
echo "SALARIO LIQ.:  R$ " . $funcionarios[0]['salarioLiquido'] . "\n";
echo "----------------------------------------\n\n";

echo "----------- CONTRACHEQUE 2 -------------\n";
echo "NOME:          " . $funcionarios[1]["nome"] . "\n";
echo "CARGO:         " . $funcionarios[1]["cargo"] . "\n";
echo "SALARIO BASE:  R$ " . $funcionarios[1]['salario_base'] . "\n";
echo "BENEFICIOS:\n";
echo "  - Refeição:  R$ " . $funcionarios[1]['beneficios']['vale_refeicao'] . "\n";
echo "  - Transporte:R$ " . $funcionarios[1]['beneficios']['vale_transporte'] . "\n";
echo "DESCONTOS:\n";
echo "  - INSS:      R$ " . $funcionarios[1]['descontoINSS'] . "\n";
echo "SALARIO BRUTO: R$ " . $bruto1 . "\n";
echo "SALARIO LIQ.:  R$ " . $funcionarios[1]['salarioLiquido'] . "\n";
echo "----------------------------------------\n";
