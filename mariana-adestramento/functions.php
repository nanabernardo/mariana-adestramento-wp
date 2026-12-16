<?php 
/**
 * Funções e configurações do tema Mariana Adestramento
 * 
 * @packge MarianaAdestramento
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 1. CONFIGURAÇÃO INICIAL DO TEMA
 * 
 * Registra os recursos nativos utilizados 
 * pelo tema Mariana Adestramento.
 */
function mariana_adestramento_setup() {

    // Permite que o WordPress controle o título da página.
    add_theme_support( 'title-tag' );

    //Habilita imagens destacadas para posts e páginas.
    add_theme_support( 'post-thumbnails' );

    //Permite configurar o logotipo pelo painel.
    add_theme_support( 
        'custom-logo',
        array(
            'height' => 120,
            'width' => 300,
            'flex-height' => true,
            'flex-width' => true,
        )
    );

    //Utiliza marcação HTML5 nos componentes nativos.
    add_theme_support(
        'html5',
        array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        )
    );

    // Melhora a integração com blocos do WordPress.
    add_theme_support( 'wp-block-styles' );

    // Permite alinhamentos largos no editor de blocos.
    add_theme_support( 'align-wide' );

    // Hablita imagens e conteúdos incorporador responsivos.
    add_theme_support( 'responsive-embeds' );

    //Registra os menus clássicos do tema.
    register_nav_menus(
        array(
            'primary' => __( 'Menu principal', 'mariana-adestramento'),
            'footer' => __( 'Menu do rodapé', 'mariana-adestramento'),
        )
    );
} 

add_action(
    'after_setup_theme',
    'mariana_adestramento_setup'
);

/**
 * 2. CARREGAMENTO DOS ESTILOS E SCRIPTS
 *
 * Utiliza as funções nativas do WordPress
 * para carregar CSS e JavaScript.
 */

function mariana_adestramento_enqueue_assets() {

    $theme_version = wp_get_theme()->get( 'Version' );

    //CSS principal do tema.
    wp_enqueue_style(
        'mariana-adestramento-style',
        get_stylesheet_uri(),
        array(),
        $theme_version
    );

     // CSS da navegação.
    $navigation_css = get_theme_file_path(
        'assets/css/navigation.css'
    );

    if ( file_exists( $navigation_css ) ) {

        wp_enqueue_style(
            'mariana-adestramento-navigation',
            get_theme_file_uri( 'assets/css/navigation.css' ),
            array( 'mariana-adestramento-style' ),
            filemtime( $navigation_css )
        );
    }

    // JavaScript da navegação.
    $navigation_js = get_theme_file_path(
        'assets/js/navigation.js'
    );

    if ( file_exists( $navigation_js ) ) {

        wp_enqueue_script(
            'mariana-adestramento-navigation',
            get_theme_file_uri( 'assets/js/navigation.js' ),
            array(),
            filemtime( $navigation_js ),
            true
        );
    }

    // JavaScript geral do tema.
    $main_js = get_theme_file_path(
        'assets/js/main.js'
    );

    if ( file_exists( $main_js ) ) {

        wp_enqueue_script(
            'mariana-adestramento-main',
            get_theme_file_uri( 'assets/js/main.js' ),
            array(),
            filemtime( $main_js ),
            true
        );
    }
}

add_action(
    'wp_enqueue_scripts',
    'mariana_adestramento_enqueue_assets'
);


/**
 * 3. ESTILOS DO EDITOR
 *
 * Permite que o editor do WordPress utilize
 * estilos próprios do tema.
 */
function mariana_adestramento_editor_setup() {

    add_theme_support( 'editor-styles' );

    $editor_css = get_theme_file_path(
        'assets/css/editor.css'
    );

    if ( file_exists( $editor_css ) ) {

        add_editor_style(
            'assets/css/editor.css'
        );
    }
}

add_action(
    'after_setup_theme',
    'mariana_adestramento_editor_setup'
);


/**
 * 4. TAMANHOS DE IMAGEM
 *
 * Registra tamanhos personalizados para
 * imagens utilizadas no site.
 */
function mariana_adestramento_image_sizes() {

    add_image_size(
        'mariana-card',
        600,
        400,
        true
    );

    add_image_size(
        'mariana-gallery',
        1200,
        800,
        false
    );
}

add_action(
    'after_setup_theme',
    'mariana_adestramento_image_sizes'
);