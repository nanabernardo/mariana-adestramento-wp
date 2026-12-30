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

/**
 * Retorna os ícones disponíveis para os serviços.
 */
function mariana_get_service_icons() { // retorna um array com 8 ícones originais
    return array(
        'star'    => 'Star',
        'droplet' => 'Droplet',
        'package' => 'Package',
        'house'   => 'House',
        'shield'  => 'Shield',
        'smile'   => 'Smile',
        'clock'   => 'Clock',
        'route'   => 'Route',
    );
}

/**
 * Registra o metadado do ícone.
 */
function mariana_register_services_icon_meta() {
    register_post_meta( // registra o campo personalizado
        'mariana_servico', // identifica a qual tipo de conteúdo o campo pertence
        'mariana_icone', // é o nome usado para armazenar informação
        array(
            'type' => 'string',
            'single' => true,
            'sanitize_callback' => 'sanitize_key', // 'sanitize_key' normaliza o identificados recebido
            'show_in_rest' => false,
        )
    );
}

add_action( 'init', 'mariana_register_services_icon_meta' );

/**
 * Adiciona a caixa de seleção de ícones.
 */
function mariana_add_service_icon_metabox() {
    add_meta_box( // cria uma caixa administrativa na edição dos serviços
        'mariana_service_icon',
        'Ícone do serviço',
        'mariana_render_service_icon_metabox',
        'mariana_servico',
        'side',
        'default',
        array(
            '__back_compat_meta_box' => false,
        )
    );
}

add_action( 'add_meta_boxes', 'mariana_add_service_icon_metabox');

/**
 * Exibe o campo de seleção.
 */
function mariana_render_service_icon_metabox( $post ) {
    $select_icon = get_post_meta(
        $post->ID,
        'mariana_icone',
        true
    );

    $icons = mariana_get_service_icons();
    wp_nonce_field( //wp_nonce_field() cria um campo de segurança que será verificado no momento de salvar
        'mariana_save_service_icon',
        'mariana_service_icon_nonce',
    );
    ?>

    <p>
        <label for="mariana_icone">
            Selecione o ícone
        </label>
    </p>

    <select name="mariana_icone" id="mariana_icone" style="width: 100%;">
        <option value="">Selecione...</option>

        <!-- cria uma opção para cada ícone -->
        <?php foreach ( $icons as $value => $label) : ?>  
            <!-- esc_attr() e esc_html() preparam os valores para uma saída segura no HTML -->
            <option 
                value="<?php echo esc_attr( $value ); ?>"
                
                <?php selected( $select_icon, $value); ?> 
            ><!-- selected() verifica qual ícone está salvo e mantém essa opção selecionada quando você abre o serviço novamente. -->
                <?php echo esc_html( $label ); ?>                
            </option>

        <?php endforeach; ?>
    </select>

    <?php
}

/**
 * Salva o ícone selecionado. é executada quando um serviço é salvo.
 */
function mariana_save_service_icon( $post_id ) {

    if (
        ! isset( $_POST['mariana_service_icon_nonce'] ) ||
        ! wp_verify_nonce(
            sanitize_text_field(
                wp_unslash( $_POST['mariana_service_icon_nonce'] )
            ),
            'mariana_save_service_icon'
        )
    ) {
        return;
    }

    if (
        defined( 'DOING_AUTOSAVE' ) &&
        DOING_AUTOSAVE
    ) {
        return;
    }

    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    if ( ! isset( $_POST['mariana_icone'] ) ) {
        return;
    }

    if ( ! is_string( $_POST['mariana_icone'] ) ) {
        return;
    }

    $icon = sanitize_key(
        wp_unslash( $_POST['mariana_icone'] )
    );

    $allowed_icons = mariana_get_service_icons();

    if ( '' === $icon ) {
        delete_post_meta( $post_id, 'mariana_icone' );
        return;
    }

    if ( ! array_key_exists( $icon, $allowed_icons ) ) {
        return;
    }

    update_post_meta( //armazena a escolha feita
        $post_id,
        'mariana_icone',
        $icon
    );
}

add_action(
    'save_post_mariana_servico',
    'mariana_save_service_icon'
);