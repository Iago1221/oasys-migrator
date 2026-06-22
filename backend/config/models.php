<?php

declare(strict_types=1);

return [
    [
        'id' => 'produto',
        'nome' => 'Produto',
        'fields' => [
            ['id' => 'sku', 'nome' => 'SKU'],
            ['id' => 'descricao', 'nome' => 'Descrição'],
            ['id' => 'tipo_item', 'nome' => 'Tipo Item'],
            ['id' => 'ncm', 'nome' => 'NCM'],
            ['id' => 'ean', 'nome' => 'EAN'],
            ['id' => 'unidade', 'nome' => 'Unidade'],
            ['id' => 'cst_origem', 'nome' => 'CST Origem'],
            ['id' => 'perfil_saida', 'nome' => 'Perfil Saída'],
            ['id' => 'perfil_entrada', 'nome' => 'Perfil Entrada'],
            ['id' => 'cest', 'nome' => 'CEST'],
            ['id' => 'altura', 'nome' => 'Altura'],
            ['id' => 'largura', 'nome' => 'Largura'],
            ['id' => 'comprimento', 'nome' => 'Comprimento'],
            ['id' => 'peso_liquido', 'nome' => 'Peso Líquido'],
            ['id' => 'peso_bruto', 'nome' => 'Peso Bruto'],
        ],
    ],
    [
        'id' => 'saldo',
        'nome' => 'Saldo',
        'fields' => [
            ['id' => 'sku', 'nome' => 'SKU'],
            ['id' => 'deposito', 'nome' => 'Depósito'],
            ['id' => 'valor_unitario', 'nome' => 'Valor Unitário'],
            ['id' => 'quantidade', 'nome' => 'Quantidade'],
        ],
    ],
    [
        'id' => 'precos',
        'nome' => 'Preços',
        'fields' => [
            ['id' => 'sku', 'nome' => 'SKU'],
            ['id' => 'tabela', 'nome' => 'Tabela'],
            ['id' => 'preco', 'nome' => 'Preço'],
        ],
    ],
];
