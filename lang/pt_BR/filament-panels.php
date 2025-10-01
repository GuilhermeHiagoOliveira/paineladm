<?php

return [
    'direction' => 'ltr',
    'actions' => [
        'billing' => [
            'resubscribe' => [
                'label' => 'Renovar assinatura',
            ],
        ],
        'logout' => [
            'label' => 'Sair',
        ],
        'open_database_notifications' => [
            'label' => 'Abrir notificações',
        ],
        'open_user_menu' => [
            'label' => 'Menu do usuário',
        ],
        'sidebar' => [
            'collapse' => [
                'label' => 'Recolher barra lateral',
            ],
            'expand' => [
                'label' => 'Expandir barra lateral',
            ],
        ],
        'theme_switcher' => [
            'dark' => [
                'label' => 'Ativar tema escuro',
            ],
            'light' => [
                'label' => 'Ativar tema claro',
            ],
            'system' => [
                'label' => 'Ativar tema do sistema',
            ],
        ],
    ],
    'avatar' => [
        'alt' => 'Avatar de :name',
    ],
    'logo' => [
        'alt' => 'Logo de :name',
    ],
    'login' => [
        'heading' => 'Entrar',
        'actions' => [
            'register' => [
                'before' => 'ou',
                'label' => 'criar uma conta',
            ],
            'request_password_reset' => [
                'label' => 'Esqueceu sua senha?',
            ],
        ],
        'form' => [
            'email' => [
                'label' => 'E-mail',
            ],
            'password' => [
                'label' => 'Senha',
            ],
            'remember' => [
                'label' => 'Lembrar-me',
            ],
            'actions' => [
                'authenticate' => [
                    'label' => 'Entrar',
                ],
            ],
        ],
        'messages' => [
            'failed' => 'Essas credenciais não foram encontradas em nossos registros.',
        ],
        'notifications' => [
            'throttled' => [
                'title' => 'Muitas tentativas de login',
                'body' => 'Tente novamente em :seconds segundos.',
            ],
        ],
    ],
    'notifications' => [
        'database' => [
            'modal' => [
                'heading' => 'Notificações',
                'actions' => [
                    'clear' => [
                        'label' => 'Limpar',
                    ],
                    'mark_all_as_read' => [
                        'label' => 'Marcar todas como lidas',
                    ],
                ],
                'empty' => [
                    'heading' => 'Sem notificações',
                    'description' => 'Verifique novamente mais tarde.',
                ],
            ],
        ],
    ],
    'pages' => [
        'health_check' => [
            'heading' => 'Verificação de integridade',
            'navigation' => [
                'label' => 'Verificação de integridade',
            ],
            'notifications' => [
                'check_results' => 'Resultados da verificação',
            ],
        ],
    ],
    'widgets' => [
        'account' => [
            'widget' => [
                'actions' => [
                    'edit' => [
                        'label' => 'Editar conta',
                    ],
                ],
            ],
        ],
        'filament_info' => [
            'actions' => [
                'open_documentation' => [
                    'label' => 'Abrir documentação',
                ],
                'open_github' => [
                    'label' => 'Abrir GitHub',
                ],
            ],
            'description' => 'Um conjunto de belos componentes TALL stack de pilha completa para Laravel.',
            'heading' => 'Bem-vindo ao Filament',
        ],
    ],
];