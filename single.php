<?php
/**
 * Tekil madde şablonu: Wikipedia tarzı ansiklopedi makalesi.
 *
 * @package BilgiPort
 */

get_header();

while ( have_posts() ) :
        the_post();
        ?>
        <main id="bp-content" class="bp-article">
                <?php echo bilgiport_breadcrumb(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

                <article <?php post_class( 'bp-article__wrap' ); ?>>
                        <header class="bp-article__head">
                                <h1 class="bp-article__title"><?php the_title(); ?></h1>
                                <?php echo bilgiport_entry_meta(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        </header>

                        <?php if ( has_post_thumbnail() ) : ?>
                                <figure class="bp-article__figure">
                                        <?php the_post_thumbnail( 'large' ); ?>
                                        <?php
                                        $caption = get_the_post_thumbnail_caption();
                                        if ( $caption ) :
                                                ?>
                                                <figcaption><?php echo esc_html( $caption ); ?></figcaption>
                                        <?php endif; ?>
                                </figure>
                        <?php endif; ?>

                        <nav class="bp-toc" id="bp-toc" hidden aria-label="<?php esc_attr_e( 'İçindekiler', 'bilgiport' ); ?>">
                                <h2><?php esc_html_e( 'İçindekiler', 'bilgiport' ); ?></h2>
                                <ol id="bp-toc-list"></ol>
                        </nav>

                        <div class="bp-article__body bp-prose" id="bp-article-body">
                                <?php the_content(); ?>
                        </div>

                        <footer class="bp-article__footer">
                                <?php
                                $tags = get_the_tag_list( '', ' ', '' );
                                if ( $tags ) :
                                        ?>
                                        <div class="bp-article__tags"><?php echo wp_kses_post( $tags ); ?></div>
                                <?php endif; ?>

                                <div class="bp-article__cats">
                                        <?php echo get_the_category_list( ', ' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                </div>

                                <?php
                                $edit_url = bilgiport_edit_link( get_post() );
                                if ( $edit_url ) :
                                        ?>
                                        <a class="bp-btn bp-btn--ghost bp-btn--small" href="<?php echo esc_url( $edit_url ); ?>">
                                                <?php echo bilgiport_icon( 'edit', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                                <?php esc_html_e( 'Editörde düzenle', 'bilgiport' ); ?>
                                        </a>
                                <?php endif; ?>
                        </footer>
                </article>

                <?php echo bilgiport_post_navigation( get_post() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
        </main>
        <?php
endwhile;

get_footer();
