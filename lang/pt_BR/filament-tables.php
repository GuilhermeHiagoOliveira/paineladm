<?php

return [
    'columns' => [
        'text' => [
            'actions' => [
                'collapse_list' => 'Mostrar :count menos',
                'expand_list' => 'Mostrar :count mais',
            ],
        ],
    ],
    'fields' => [
        'bulk_select_page' => [
            'label' => 'Selecionar/desmarcar todos os itens para ações em lote.',
        ],
        'bulk_select_record' => [
            'label' => 'Selecionar/desmarcar item :key para ações em lote.',
        ],
        'bulk_select_group' => [
            'label' => 'Selecionar/desmarcar grupo :title para ações em lote.',
        ],
        'search' => [
            'label' => 'Pesquisar',
            'placeholder' => 'Pesquisar',
            'indicator' => 'Pesquisar',
        ],
    ],
    'summary' => [
        'heading' => 'Resumo',
        'subheadings' => [
            'all' => 'Todos os :label',
            'group' => 'Resumo do :group',
            'page' => 'Esta página',
        ],
        'summarizers' => [
            'average' => [
                'label' => 'Média',
            ],
            'count' => [
                'label' => 'Contagem',
            ],
            'sum' => [
                'label' => 'Soma',
            ],
        ],
    ],
    'actions' => [
        'disable_reordering' => [
            'label' => 'Finalizar reordenação de registros',
        ],
        'enable_reordering' => [
            'label' => 'Reordenar registros',
        ],
        'filter' => [
            'label' => 'Filtrar',
        ],
        'group' => [
            'label' => 'Agrupar',
        ],
        'open_bulk_actions' => [
            'label' => 'Ações em lote',
        ],
        'toggle_columns' => [
            'label' => 'Alternar colunas',
        ],
    ],
    'empty' => [
        'heading' => 'Nenhum :model encontrado',
        'description' => 'Crie um :model para começar.',
    ],
    'filters' => [
        'actions' => [
            'remove' => [
                'label' => 'Remover filtro',
            ],
            'remove_all' => [
                'label' => 'Remover todos os filtros',
                'tooltip' => 'Remover todos os filtros',
            ],
            'reset' => [
                'label' => 'Resetar',
            ],
        ],
        'heading' => 'Filtros',
        'indicator' => 'Filtros ativos',
        'multi_select' => [
            'placeholder' => 'Todos',
        ],
        'select' => [
            'placeholder' => 'Todos',
        ],
        'trashed' => [
            'label' => 'Registros deletados',
            'only_trashed' => 'Apenas registros deletados',
            'with_trashed' => 'Com registros deletados',
            'without_trashed' => 'Sem registros deletados',
        ],
    ],
    'grouping' => [
        'fields' => [
            'group' => [
                'label' => 'Agrupar por',
                'placeholder' => 'Agrupar por',
            ],
            'direction' => [
                'label' => 'Direção do agrupamento',
                'options' => [
                    'asc' => 'Crescente',
                    'desc' => 'Decrescente',
                ],
            ],
        ],
    ],
    'reorder_indicator' => 'Arraste e solte os registros em ordem.',
    'selection_indicator' => [
        'selected_count' => '1 registro selecionado|:count registros selecionados',
        'actions' => [
            'select_all' => [
                'label' => 'Selecionar todos os :count',
            ],
            'deselect_all' => [
                'label' => 'Desmarcar todos',
            ],
        ],
    ],
    'sorting' => [
        'fields' => [
            'column' => [
                'label' => 'Ordenar por',
            ],
            'direction' => [
                'label' => 'Direção da ordenação',
                'options' => [
                    'asc' => 'Crescente',
                    'desc' => 'Decrescente',
                ],
            ],
        ],
    ],
];