<?php
/**
 * Tekil fotoğraf şablonu: büyük görsel, lisans ve indirme.
 *
 * @package BilgiPort
 */

get_header();

while ( have_posts() ) :
        the_post();
        $post     = get_post();
        $thumb_id = (int) get_post_thumbnail_id( $post );
        $full     = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'full' ) : '';
        $license  = (string) get_post_meta( $post->ID, '_bilgiport_license', true );
        $license  = $license ?: __( 'Serbest lisans', 'bilgiport' );
        ?>
        <main id="bp-content" class="bp-photo-single">
                <?php echo bilgiport_breadcrumb(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

                <article class="bp-photo-wrap">
                        <?php if ( $thumb_id ) : ?>
                                <figure class="bp-photo-hero">
                                        <?php echo wp_get_attachment_image( $thumb_id, 'full' ); ?>
                                </figure>

                                <div class="bp-photo-toolbar">
                                        <a class="bp-btn bp-btn--accent" href="<?php echo esc_url( $full ); ?>" download>
                                                <?php echo bilgiport_icon( 'download', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                                <?php esc_html_e( 'Tam boyut indir', 'bilgiport' ); ?>
                                        </a>
                                        <span class="bp-photo-license bp-tag"><?php echo esc_html( $license ); ?></span>
                                        <span class="bp-photo-author">
                                                <?php echo bilgiport_icon( 'user', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                                <?php echo esc_html( get_the_author_meta( 'display_name' ) ); ?>
                                        </span>
                                </div>
                        <?php endif; ?>

                        <h1 class="bp-photo-title"><?php the_title(); ?></h1>

                        <div class="bp-photo-desc bp-prose">
                                <?php the_content(); ?>
                        </div>

                        <div class="bp-photo-cats">
                                <?php echo get_the_term_list( $post->ID, 'bilgiport_photo_cat', '', ', ', '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        </div>
                </article>

                <?php echo bilgiport_post_navigation( $post ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
        </main>
        <?php
endwhile;

get_footer();
