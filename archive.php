<?php
/**
 * Arşiv şablonu: kategori/etiket/tarih arşivleri ve içerik tipi arşivleri.
 *
 * Video, fotoğraf ve sosyal arşivleri ilgili portal kimliğinde listeler.
 *
 * @package BilgiPort
 */

get_header();

$is_video  = is_post_type_archive( 'bilgiport_video' ) || is_tax( 'bilgiport_video_cat' );
$is_photo  = is_post_type_archive( 'bilgiport_photo' ) || is_tax( 'bilgiport_photo_cat' );
$is_status = is_post_type_archive( 'bilgiport_status' ) || is_tax( 'bilgiport_status_tag' );
?>

<main id="bp-content" class="bp-archive">
        <?php if ( $is_video ) : ?>
                <section class="bp-archive__hero">
                        <h1><?php echo bilgiport_icon( 'video', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php echo esc_html( wp_strip_all_tags( get_the_archive_title() ) ); ?></h1>
                        <?php the_archive_description( '<div class="bp-archive__desc">', '</div>' ); ?>
                        <?php echo bilgiport_term_chips( 'bilgiport_video_cat' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                </section>

                <?php if ( have_posts() ) : ?>
                        <div class="bp-video-grid">
                                <?php
                                while ( have_posts() ) :
                                        the_post();
                                        echo bilgiport_render_video_card( get_post() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                                endwhile;
                                ?>
                        </div>
                        <?php bilgiport_pagination(); ?>
                <?php else : ?>
                        <div class="bp-panel bp-empty">
                                <p><?php esc_html_e( 'Bu kategoride video yok.', 'bilgiport' ); ?></p>
                        </div>
                <?php endif; ?>

        <?php elseif ( $is_photo ) : ?>
                <section class="bp-archive__hero">
                        <h1><?php echo bilgiport_icon( 'camera', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php echo esc_html( wp_strip_all_tags( get_the_archive_title() ) ); ?></h1>
                        <?php the_archive_description( '<div class="bp-archive__desc">', '</div>' ); ?>
                        <?php echo bilgiport_term_chips( 'bilgiport_photo_cat' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                </section>

                <?php if ( have_posts() ) : ?>
                        <div class="bp-masonry">
                                <?php
                                while ( have_posts() ) :
                                        the_post();
                                        echo bilgiport_render_photo_card( get_post() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                                endwhile;
                                ?>
                        </div>
                        <?php bilgiport_pagination(); ?>
                        <dialog class="bp-lightbox" id="bpLightbox" aria-label="<?php esc_attr_e( 'Görsel önizleme', 'bilgiport' ); ?>">
                                <button type="button" class="bp-lightbox__close" data-lightbox-close aria-label="<?php esc_attr_e( 'Kapat', 'bilgiport' ); ?>">
                                        <?php echo bilgiport_icon( 'close', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                </button>
                                <figure>
                                        <img id="bpLightboxImg" src="" alt="" />
                                        <figcaption>
                                                <strong id="bpLightboxTitle"></strong>
                                                <span id="bpLightboxMeta"></span>
                                                <a id="bpLightboxDownload" class="bp-btn bp-btn--accent bp-btn--small" download>
                                                        <?php echo bilgiport_icon( 'download', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                                        <?php esc_html_e( 'İndir', 'bilgiport' ); ?>
                                                </a>
                                        </figcaption>
                                </figure>
                        </dialog>
                <?php else : ?>
                        <div class="bp-panel bp-empty">
                                <p><?php esc_html_e( 'Bu kategoride fotoğraf yok.', 'bilgiport' ); ?></p>
                        </div>
                <?php endif; ?>

        <?php elseif ( $is_status ) : ?>
                <section class="bp-archive__hero">
                        <h1><?php echo bilgiport_icon( 'users', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php echo esc_html( wp_strip_all_tags( get_the_archive_title() ) ); ?></h1>
                        <?php the_archive_description( '<div class="bp-archive__desc">', '</div>' ); ?>
                </section>

                <?php
                global $wp_query;
                bilgiport_render_social_section( $wp_query, wp_strip_all_tags( (string) get_the_archive_title() ) );
                ?>

        <?php else : ?>
                <section class="bp-archive__hero bp-archive__hero--enc">
                        <h1><?php echo esc_html( wp_strip_all_tags( get_the_archive_title() ) ); ?></h1>
                        <?php the_archive_description( '<div class="bp-archive__desc">', '</div>' ); ?>
                </section>

                <?php if ( have_posts() ) : ?>
                        <div class="bp-panel bp-rows">
                                <?php
                                while ( have_posts() ) :
                                        the_post();
                                        echo bilgiport_render_article_row( get_post() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                                endwhile;
                                ?>
                        </div>
                        <?php bilgiport_pagination(); ?>
                <?php else : ?>
                        <div class="bp-panel bp-empty">
                                <?php echo bilgiport_icon( 'file', 40 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                <p><?php esc_html_e( 'Bu arşivde içerik yok.', 'bilgiport' ); ?></p>
                                <a class="bp-btn bp-btn--accent" href="<?php echo esc_url( bilgiport_random_url() ); ?>"><?php esc_html_e( 'Rastgele maddeye göz at', 'bilgiport' ); ?></a>
                        </div>
                <?php endif; ?>
        <?php endif; ?>
</main>

<?php
get_footer();
