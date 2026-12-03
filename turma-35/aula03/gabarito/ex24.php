<?php
/*
 * Gabarito — Exercício 24: Vitrine da Loja com Ternário
 * Bônus — Operador Ternário (Intermediário)
 */

$produtos = [
    'celular'  => ['preco' => 800,  'estoque' => 5],
    'notebook' => ['preco' => 1600, 'estoque' => 0],
    'mouse'    => ['preco' => 200,  'estoque' => 12]
];

$clienteVip = trim(readline("Você é cliente VIP? (s/n) ")) == 's';

$celular = $produtos['celular'];
$dispCelular  = $celular['estoque'] > 0 ? 'Disponível' : 'Esgotado';
$precoCelular = $clienteVip ? $celular['preco'] * 0.9 : $celular['preco'];
echo "celular - R$ $precoCelular - $dispCelular\n";

$notebook = $produtos['notebook'];
$dispNotebook  = $notebook['estoque'] > 0 ? 'Disponível' : 'Esgotado';
$precoNotebook = $clienteVip ? $notebook['preco'] * 0.9 : $notebook['preco'];
echo "notebook - R$ $precoNotebook - $dispNotebook\n";

$mouse = $produtos['mouse'];
$dispMouse  = $mouse['estoque'] > 0 ? 'Disponível' : 'Esgotado';
$precoMouse = $clienteVip ? $mouse['preco'] * 0.9 : $mouse['preco'];
echo "mouse - R$ $precoMouse - $dispMouse\n";
