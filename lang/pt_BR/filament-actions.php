<?php

return [
    'single' => [
        'label' => 'Criar',
        'modal' => [
            'heading' => 'Criar :label',
            'actions' => [
                'create' => [
                    'label' => 'Criar',
                ],
                'create_another' => [
                    'label' => 'Criar e criar outro',
                ],
            ],
        ],
        'notifications' => [
            'created' => [
                'title' => 'Criado',
            ],
        ],
    ],
    'edit' => [
        'single' => [
            'label' => 'Editar',
            'modal' => [
                'heading' => 'Editar :label',
                'actions' => [
                    'save' => [
                        'label' => 'Salvar alterações',
                    ],
                ],
            ],
            'notifications' => [
                'saved' => [
                    'title' => 'Salvo',
                ],
            ],
        ],
    ],
    'delete' => [
        'single' => [
            'label' => 'Deletar',
            'modal' => [
                'heading' => 'Deletar :label',
                'actions' => [
                    'delete' => [
                        'label' => 'Deletar',
                    ],
                ],
            ],
            'notifications' => [
                'deleted' => [
                    'title' => 'Deletado',
                ],
            ],
        ],
        'multiple' => [
            'label' => 'Deletar selecionados',
            'modal' => [
                'heading' => 'Deletar :label selecionados',
                'actions' => [
                    'delete' => [
                        'label' => 'Deletar',
                    ],
                ],
            ],
            'notifications' => [
                'deleted' => [
                    'title' => 'Deletados',
                ],
            ],
        ],
    ],
    'force_delete' => [
        'single' => [
            'label' => 'Forçar exclusão',
            'modal' => [
                'heading' => 'Forçar exclusão :label',
                'actions' => [
                    'delete' => [
                        'label' => 'Deletar',
                    ],
                ],
            ],
            'notifications' => [
                'deleted' => [
                    'title' => 'Deletado',
                ],
            ],
        ],
        'multiple' => [
            'label' => 'Forçar exclusão dos selecionados',
            'modal' => [
                'heading' => 'Forçar exclusão dos :label selecionados',
                'actions' => [
                    'delete' => [
                        'label' => 'Deletar',
                    ],
                ],
            ],
            'notifications' => [
                'deleted' => [
                    'title' => 'Deletados',
                ],
            ],
        ],
    ],
    'restore' => [
        'single' => [
            'label' => 'Restaurar',
            'modal' => [
                'heading' => 'Restaurar :label',
                'actions' => [
                    'restore' => [
                        'label' => 'Restaurar',
                    ],
                ],
            ],
            'notifications' => [
                'restored' => [
                    'title' => 'Restaurado',
                ],
            ],
        ],
        'multiple' => [
            'label' => 'Restaurar selecionados',
            'modal' => [
                'heading' => 'Restaurar :label selecionados',
                'actions' => [
                    'restore' => [
                        'label' => 'Restaurar',
                    ],
                ],
            ],
            'notifications' => [
                'restored' => [
                    'title' => 'Restaurados',
                ],
            ],
        ],
    ],
    'replicate' => [
        'single' => [
            'label' => 'Replicar',
            'modal' => [
                'heading' => 'Replicar :label',
                'actions' => [
                    'replicate' => [
                        'label' => 'Replicar',
                    ],
                ],
            ],
            'notifications' => [
                'replicated' => [
                    'title' => 'Replicado',
                ],
            ],
        ],
    ],
];