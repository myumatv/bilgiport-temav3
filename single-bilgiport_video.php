<?php
/**
 * Tekil video şablonu: koyu tema, gizlilik odaklı gömme.
 *
 * @package BilgiPort
 */

get_header();

while ( have_posts() ) :
        the_post();
        $post      = get_post();
        $video_url = (string) get_post_meta( $post->ID, '_bilgiport_video_url', true );
        $embed     = bilgiport_video_embed( $video_url );

        // Görüntüleme sayacı (sunucu tarafı).
        $views = (int) get_post_meta( $post->ID, '_bilgiport_views', true );
        update_post_meta( $post->ID, '_bilgiport_views', $views + 1 );
        $views++;
        ?>
        <main id="bp-content" class="bp-video-single">
                <?php echo bilgiport_breadcrumb(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

                <div class="bp-video-layout">
                        <article class="bp-video-main">
                                <div class="bp-video-player">
                                        <?php
                                        if ( $embed ) {
                                                echo $embed; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- beyaz listedeki güvenli iframe.
                                        } elseif ( has_post_thumbnail() ) {
                                                echo wp_get_attachment_image( (int) get_post_thumbnail_id(), 'full' );
                                        } else {
                                                echo '<div class="bp-video-player__placeholder">' . bilgiport_icon( 'video', 44 ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                                        }
                                        ?>
                                </div>

                                <h1 class="bp-video-title"><?php the_title(); ?></h1>

                                <div class="bp-video-meta">
                                        <span><?php echo bilgiport_icon( 'eye', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php echo esc_html( number_format_i18n( $views ) ); ?> <?php esc_html_e( 'görüntüleme', 'bilgiport' ); ?></span>
                                        <span aria-hidden="true">·</span>
                                        <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
                                        <span aria-hidden="true">·</span>
                                        <span><?php echo esc_html( get_the_author_meta( 'display_name' ) ); ?></span>
                                        <?php echo get_the_term_list( $post->ID, 'bilgiport_video_cat', '', ', ', '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                </div>

                                <div class="bp-video-desc bp-prose">
                                        <?php the_content(); ?>
                                </div>

                                <?php echo bilgiport_post_navigation( $post ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        </article>

                        <aside class="bp-video-side">
                                <h2><?php esc_html_e( 'Önceki / Sonraki', 'bilgiport' ); ?></h2>
                                <div class="bp-video-side__nav">
                                        <?php
                                        $prev = get_previous_post();
                                        $next = get_next_post();

                                        if ( $prev instanceof WP_Post ) {
                                                printf(
                                                        '<a class="bp-video-side__item bp-video-side__item--prev" href="%1$s"><span class="bp-video-side__dir">%2$s</span><span class="bp-video-side__title">%3$s</span></a>',
                                                        esc_url( get_permalink( $prev ) ),
                                                        esc_html__( '← Önceki video', 'bilgiport' ),
                                                        esc_html( get_the_title( $prev ) )
                                                );
                                        }

                                        if ( $next instanceof WP_Post ) {
                                                printf(
                                                        '<a class="bp-video-side__item bp-video-side__item--next" href="%1$s"><span class="bp-video-side__dir">%2$s</span><span class="bp-video-side__title">%3$s</span></a>',
                                                        esc_url( get_permalink( $next ) ),
                                                        esc_html__( 'Sonraki video →', 'bilgiport' ),
                                                        esc_html( get_the_title( $next ) )
                                                );
                                        }

                                        if ( ! $prev && ! $next ) {
                                                echo '<p class="bp-empty-note">' . esc_html__( 'Başka video yok.', 'bilgiport' ) . '</p>';
                                        }
                                        ?>
                                </div>
                        </aside>
                </div>
        </main>
        <?php
endwhile;

get_footer();
