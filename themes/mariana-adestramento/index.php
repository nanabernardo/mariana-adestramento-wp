<?php
/**
 * Template principal do tema Mariana Adestramento.
 *
 * Utilizado como fallback quando o WordPress
 * não encontra um template mais específico.
 *
 * @package MarianaAdestramento
 */

get_header();
?>

<main id="conteudo" class="site-main">

    <div class="container">

        <?php if ( have_posts() ) : ?>

            <?php if ( is_home() && ! is_front_page() ) : ?>

                <header class="page-header">
                    <h1 class="page-title">
                        <?php single_post_title(); ?>
                    </h1>
                </header>

            <?php elseif ( is_archive() ) : ?>

                <header class="page-header">
                    <?php the_archive_title( '<h1 class="page-title">', '</h1>' ); ?>
                    <?php the_archive_description( '<div class="archive-description">', '</div>' ); ?>
                </header>

            <?php endif; ?>

            <div class="content-area">

                <?php while ( have_posts() ) : the_post(); ?>

                    <article
                        id="post-<?php the_ID(); ?>"
                        <?php post_class( 'content-entry' ); ?>
                    >

                        <header class="entry-header">

                            <?php if ( is_singular() ) : ?>

                                <?php the_title(
                                    '<h1 class="entry-title">',
                                    '</h1>'
                                ); ?>

                            <?php else : ?>

                                <h2 class="entry-title">
                                    <a href="<?php echo esc_url( get_permalink() ); ?>">
                                        <?php echo esc_html( get_the_title() ); ?>
                                    </a>
                                </h2>

                            <?php endif; ?>

                        </header>

                        <div class="entry-content">

                            <?php if ( is_singular() ) : ?>

                                <?php the_content(); ?>

                                <?php
                                wp_link_pages(
                                    array(
                                        'before' => '<nav class="page-links" aria-label="' .
                                            esc_attr__( 'Páginas do conteúdo', 'mariana-adestramento' ) .
                                            '">',
                                        'after'  => '</nav>',
                                    )
                                );
                                ?>

                            <?php else : ?>

                                <?php the_excerpt(); ?>

                            <?php endif; ?>

                        </div>

                    </article>

                <?php endwhile; ?>

            </div>

            <?php if ( ! is_singular() ) : ?>

                <nav
                    class="pagination-wrapper"
                    aria-label="<?php echo esc_attr__( 'Navegação entre páginas', 'mariana-adestramento' ); ?>"
                >

                    <?php
                    the_posts_pagination(
                        array(
                            'mid_size'  => 2,
                            'prev_text' => __( 'Anterior', 'mariana-adestramento' ),
                            'next_text' => __( 'Próxima', 'mariana-adestramento' ),
                        )
                    );
                    ?>

                </nav>

            <?php endif; ?>

        <?php else : ?>

            <section class="no-results not-found">

                <header class="page-header">

                    <h1 class="page-title">
                        <?php esc_html_e( 'Nenhum conteúdo encontrado', 'mariana-adestramento' ); ?>
                    </h1>

                </header>

                <div class="page-content">

                    <p>
                        <?php esc_html_e(
                            'Não encontramos conteúdo disponível nesta página.',
                            'mariana-adestramento'
                        ); ?>
                    </p>

                    <?php get_search_form(); ?>

                </div>

            </section>

        <?php endif; ?>

    </div>

</main>

<?php
get_footer();