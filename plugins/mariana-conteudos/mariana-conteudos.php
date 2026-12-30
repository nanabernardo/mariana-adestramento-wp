<?php
/**
 * Plugin Name: Mariana Adestramento - Conteúdos
 * Description: Tipos de conteúdo personalizados do site.
 * Version: 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function mariana_register_services() {
    register_post_type(
        'mariana_servico',
        array(
            'labels' => array(
                'name' => 'Serviços',
                'singular_name' => 'Serviço',
                'add_new_item' => 'Adicionar serviço',
                'edit_item' => 'Editar serviço',
            ),

            'public' => true,
            'show_in_rest' => true,

            'supports' => array(
                'title',
                'editor',
                'thumbnail',
                'revisions',
            ),
            'menu_icon' => 'dashicons-pets',
        )
    );
}

add_action( 'init', 'mariana_register_services' );

/**
 * Registra os grupos de serviços.
 */

function mariana_register_services_groups() {
    register_taxonomy( //cria classificação personalizada
        'grupo_servico',
        array( 'mariana_servico' ), //associa os grupos ao CPT que já foi criado
        array(
            'labels' => array(
                'name' => 'Grupos de serviços',
                'singular_name' => 'Grupo de serviço',
                'search_items' => 'Buscar grupos',
                'all_items' => 'Todos os grupo',
                'edit_items' => 'Editar grupo',
                'update_item' => 'Atualizar grupo',
                'add_new_name' => 'Adicionar grupo',
                'new_item_name' => 'Nome do novo grupo',
                'menu_name' => 'Grupos de serviços',
            ),

            'hierarchical' => true, //permite organizar os grupos como categorias
            'public' => true,
            'show_ui' => true,
            'show_admin_column' => true, // mostra o grupo na listagem dos serviços
            'show_in_rest' => true, // dispobibiliza a taxonomia ao editor de blocos
            'rewrite' => false, // evita criar URLs públicas específicas para os grupos nesta etapa
        )
    );
}

add_action( 'init', 'mariana_register_services_groups' );