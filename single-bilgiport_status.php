<?php
/**
 * Tekil sosyal gönderisi şablonu.
 *
 * @package BilgiPort
 */

get_header();

while ( have_posts() ) :
        the_post();
        ?>
        <main id="bp-content" class="bp-status-single">
                <div class="bp-status-single__inner">
                        <?php echo bilgiport_breadcrumb(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

                        <?php echo bilgiport_render_status_card( get_post() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

                        <div class="bp-status-single__nav">
                                <a class="bp-btn bp-btn--ghost bp-btn--small" href="<?php echo esc_url( bilgiport_portal_url( 'social' ) ); ?>">
                                        <?php esc_html_e( 'Akışa geri dön', 'bilgiport' ); ?>
                                </a>
                                <?php if ( current_user_can( 'edit_posts' ) ) : ?>
                                        <?php
                                        $edit_url = bilgiport_edit_link( get_post() );
                                        if ( $edit_url ) :
                                                ?>
                                                <a class="bp-btn bp-btn--ghost bp-btn--small" href="<?php echo esc_url( $edit_url ); ?>"><?php esc_html_e( 'Editörde düzenle', 'bilgiport' ); ?></a>
                                        <?php endif; ?>
                                <?php endif; ?>
                        </div>

                        <?php echo bilgiport_post_navigation( get_post() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                </div>
        </main>
        <?php
endwhile;

get_footer();
