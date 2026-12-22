<?php
/**
 * Cabeçalho principal do tema.
 * 
 * package Mariana_Adestramento
 */
?>

<!doctype html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta 
        name="viewport"
        content="width=device-width, initial-scale=1"
    >
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<?php wp_body_open(); ?>

<a class="skip-link" href="#conteudo">
    <?php
    esc_html_e(
        'Pular para o conteúdo',
        'mariana-adestramento'
    );
    ?>
</a>

<header class="site-header" id="site-header">

    <div class="site-header__container">

        <div class="site-header__branding">

            <?php if (has_custom_logo()) : ?>

                <?php the_custom_logo(); ?>

            <?php else : ?>

                <a 
                    class="site-header__site-name"
                    href="<?php echo esc_url(home_url('/')); ?>"
                    rel="home"
                >
                    <?php
                    echo esc_html(
                        get_bloginfo('name')
                    );
                    ?>
                </a>
            <?php endif; ?>

        </div>

        <?php if (has_nav_menu('primary')) : ?>

            <button
                class="site-header__menu-toggle"
                type="button"
                aria-controls="primary-navigation"
                aria-expanded="false"
                aria-label="<?php esc_attr_e(
                    'Abrir menu de navegação',
                    'mariana-adestramento'
                ); ?>"
                hidden    
            >
                <span
                    class="site-header__menu-icon"
                    aria-hidden="true"
                ></span>
            </button>

            <nav
                class="site-header__navigation"
                id="primary-navigation"
                aria-label="<?php esc_attr_e(
                    'Navegação principal',
                    'mariana-adestramento'
                ); ?>"
            >

                <?php
                wp_nav_menu(
                    array(
                        'theme_location' => 'primary',
                        'menu_id' => 'primary-menu',
                        'menu_class' => 'primary-menu',
                        'container' => false,
                        'fallback_cb' => false,
                        'depth' => 1,
                    )
                ); 
                ?>

            </nav>

        <?php endif; ?>
    </div>
</header>

<div class="site-header__overlay" hidden aria-hidden="true"></div>