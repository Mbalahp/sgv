<?php

/*
 * Catálogo único de permissões do painel.
 *
 * A chave de cada grupo corresponde ao recurso/segmento do nome da rota e as
 * chaves internas correspondem às ações que o middleware autoriza. Os textos
 * são os rótulos apresentados na matriz de perfis.
 */
return [
    'dashboard' => [
        'view' => 'Ver painel',
    ],
    'employees' => [
        'view' => 'Ver funcionários',
        'create' => 'Criar funcionários',
        'update' => 'Editar funcionários',
        'delete' => 'Desativar funcionários',
    ],
    'roles' => [
        'view' => 'Ver perfis de acesso',
        'create' => 'Criar perfis de acesso',
        'update' => 'Editar perfis de acesso',
        'delete' => 'Apagar perfis de acesso',
    ],
    'activity_logs' => [
        'view' => 'Ver registo de atividades',
    ],
    'sales' => [
        'view' => 'Ver vendas',
        'create' => 'Registar vendas',
        'update' => 'Editar vendas',
        'delete' => 'Apagar vendas',
        'report' => 'Exportar relatório de vendas',
    ],
    'products' => [
        'view' => 'Ver produtos',
        'create' => 'Criar produtos',
        'update' => 'Editar produtos',
        'delete' => 'Apagar produtos',
        'report' => 'Exportar relatório de produtos',
    ],
    'categories' => [
        'view' => 'Ver categorias',
        'create' => 'Criar categorias',
        'update' => 'Editar categorias',
        'delete' => 'Apagar categorias',
        'report' => 'Exportar relatório de categorias',
    ],
    'subcategories' => [
        'view' => 'Ver subcategorias',
        'create' => 'Criar subcategorias',
        'update' => 'Editar subcategorias',
        'delete' => 'Apagar subcategorias',
        'report' => 'Exportar relatório de subcategorias',
    ],
    'clients' => [
        'view' => 'Ver clientes',
        'create' => 'Criar clientes',
        'update' => 'Editar clientes',
        'delete' => 'Apagar clientes',
        'report' => 'Exportar relatório de clientes',
    ],
    'suppliers' => [
        'view' => 'Ver fornecedores',
        'create' => 'Criar fornecedores',
        'update' => 'Editar fornecedores',
        'delete' => 'Apagar fornecedores',
        'report' => 'Exportar relatório de fornecedores',
    ],
    'orders' => [
        'view' => 'Ver encomendas',
        'update' => 'Atualizar encomendas',
    ],
];
