<?php

return [
    'fields' => [
        'code_editor' => [
            'actions' => [
                'copy_to_clipboard' => [
                    'label' => 'Copiar para área de transferência',
                ],
            ],
        ],
        'date_time' => [
            'actions' => [
                'clear' => [
                    'label' => 'Limpar',
                ],
                'now' => [
                    'label' => 'Agora',
                ],
            ],
        ],
        'file_upload' => [
            'editor' => [
                'actions' => [
                    'cancel' => [
                        'label' => 'Cancelar',
                    ],
                    'drag_crop' => [
                        'label' => 'Modo de arrastar "cortar"',
                    ],
                    'drag_move' => [
                        'label' => 'Modo de arrastar "mover"',
                    ],
                    'flip_horizontal' => [
                        'label' => 'Virar imagem horizontalmente',
                    ],
                    'flip_vertical' => [
                        'label' => 'Virar imagem verticalmente',
                    ],
                    'move_down' => [
                        'label' => 'Mover imagem para baixo',
                    ],
                    'move_left' => [
                        'label' => 'Mover imagem para esquerda',
                    ],
                    'move_right' => [
                        'label' => 'Mover imagem para direita',
                    ],
                    'move_up' => [
                        'label' => 'Mover imagem para cima',
                    ],
                    'reset' => [
                        'label' => 'Resetar',
                    ],
                    'rotate_left' => [
                        'label' => 'Girar imagem para esquerda',
                    ],
                    'rotate_right' => [
                        'label' => 'Girar imagem para direita',
                    ],
                    'save' => [
                        'label' => 'Salvar',
                    ],
                    'zoom_100' => [
                        'label' => 'Zoom da imagem para 100%',
                    ],
                    'zoom_in' => [
                        'label' => 'Aumentar zoom',
                    ],
                    'zoom_out' => [
                        'label' => 'Diminuir zoom',
                    ],
                ],
            ],
            'loading_indicator' => 'Carregando...',
            'placeholder' => 'Clique aqui ou arraste arquivos para enviar',
            'remove_file' => [
                'label' => 'Remover arquivo',
            ],
        ],
        'key_value' => [
            'actions' => [
                'add' => [
                    'label' => 'Adicionar linha',
                ],
                'delete' => [
                    'label' => 'Deletar linha',
                ],
                'reorder' => [
                    'label' => 'Reordenar linha',
                ],
            ],
            'fields' => [
                'key' => [
                    'label' => 'Chave',
                ],
                'value' => [
                    'label' => 'Valor',
                ],
            ],
        ],
        'markdown_editor' => [
            'toolbar_buttons' => [
                'attach_files' => 'Anexar arquivos',
                'blockquote' => 'Citação',
                'bold' => 'Negrito',
                'bullet_list' => 'Lista com marcadores',
                'code_block' => 'Bloco de código',
                'heading' => 'Cabeçalho',
                'italic' => 'Itálico',
                'link' => 'Link',
                'ordered_list' => 'Lista numerada',
                'redo' => 'Refazer',
                'strike' => 'Tachado',
                'table' => 'Tabela',
                'undo' => 'Desfazer',
            ],
        ],
        'repeater' => [
            'actions' => [
                'add' => [
                    'label' => 'Adicionar a :label',
                ],
                'add_between' => [
                    'label' => 'Inserir entre',
                ],
                'delete' => [
                    'label' => 'Deletar',
                ],
                'duplicate' => [
                    'label' => 'Duplicar',
                ],
                'expand' => [
                    'label' => 'Expandir',
                ],
                'expand_all' => [
                    'label' => 'Expandir todos',
                ],
                'collapse' => [
                    'label' => 'Recolher',
                ],
                'collapse_all' => [
                    'label' => 'Recolher todos',
                ],
                'move_down' => [
                    'label' => 'Mover para baixo',
                ],
                'move_up' => [
                    'label' => 'Mover para cima',
                ],
                'reorder' => [
                    'label' => 'Reordenar',
                ],
            ],
        ],
        'rich_editor' => [
            'dialogs' => [
                'link' => [
                    'actions' => [
                        'link' => 'Link',
                        'unlink' => 'Desvincular',
                    ],
                    'label' => 'URL',
                    'placeholder' => 'Digite uma URL',
                ],
            ],
            'toolbar_buttons' => [
                'attach_files' => 'Anexar arquivos',
                'blockquote' => 'Citação',
                'bold' => 'Negrito',
                'bullet_list' => 'Lista com marcadores',
                'code_block' => 'Bloco de código',
                'h1' => 'Título',
                'h2' => 'Cabeçalho',
                'h3' => 'Subcabeçalho',
                'italic' => 'Itálico',
                'link' => 'Link',
                'ordered_list' => 'Lista numerada',
                'redo' => 'Refazer',
                'strike' => 'Tachado',
                'underline' => 'Sublinhado',
                'undo' => 'Desfazer',
            ],
        ],
        'select' => [
            'actions' => [
                'create_option' => [
                    'modal' => [
                        'heading' => 'Criar',
                        'actions' => [
                            'create' => [
                                'label' => 'Criar',
                            ],
                            'create_another' => [
                                'label' => 'Criar e criar outro',
                            ],
                        ],
                    ],
                ],
                'edit_option' => [
                    'modal' => [
                        'heading' => 'Editar',
                        'actions' => [
                            'save' => [
                                'label' => 'Salvar',
                            ],
                        ],
                    ],
                ],
            ],
            'boolean' => [
                'true' => 'Sim',
                'false' => 'Não',
            ],
            'loading_message' => 'Carregando...',
            'max_items_message' => 'Apenas :count podem ser selecionados.',
            'no_search_results_message' => 'Nenhuma opção corresponde à sua pesquisa.',
            'placeholder' => 'Selecione uma opção',
            'searching_message' => 'Pesquisando...',
            'search_prompt' => 'Digite para pesquisar...',
        ],
        'tags_input' => [
            'placeholder' => 'Nova tag',
        ],
        'wizard' => [
            'actions' => [
                'previous_step' => [
                    'label' => 'Voltar',
                ],
                'next_step' => [
                    'label' => 'Próximo',
                ],
            ],
        ],
    ],
];