<?php
/**
 * Rodapé principal do tema
 * 
 * @package Mariana_Adestramento
 */
?>

<footer class="site-footer" id="site-footer">

    <div class="site-footer__container">

        <div class="site-footer__branding">

            <p class="site-footer__site-name">
                <?php
                echo esc_html(
                    get_bloginfo('name')
                );
                ?>
            </p>

        </div>

        <?php if (has_nav_menu('footer')) : ?>

            <nav
                class="site-footer__navigation"
                aria-label="<?php esc_sttr_e(
                    'Navegação do rodapé',
                    'mariana-adestramento'
                ); ?>"   
            >
                <?php 
                wp_nav_menu(
                    array(
                        'theme_location' => 'footer',
                        'menu_id' => 'footer-menu',
                        'menu_class' => 'footer-menu',
                        'container' => false,
                        'fallback' => false,
                        'depth' => 1,
                    )
                );
                ?>                
            </nav>
        <?php endif; ?>

        <div class="site-footer__bottom">

            <p class="site-footer__copyright">

                &copy;
                <?php echo esc_html(wp_date('Y')); ?>

                <?php
                echo esc_html(
                    get_bloginfo('name')
                ); 
                ?>

            </p>

        </div>

        
    </div>
</footer>

<?php wp_footer(); ?>

</body>
</html>