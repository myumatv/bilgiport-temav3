<?php
/**
 * Ana sayfa: Wikipedia/Grokipedia esintili ansiklopedi girişi.
 *
 * @package BilgiPort
 */

get_header();

$featured  = bilgiport_get_featured_post();
$stats     = bilgiport_stats();
$popular   = new WP_Query(
        array(
                'post_type'           => 'post',
                'post_status'         => 'publish',
                'posts_per_page'      => 6,
                'orderby'             => 'comment_count',
                'order'               => 'DESC',
                'no_found_rows'       => true,
                'ignore_sticky_posts' => true,
        )
);
$recent_edits = new WP_Query(
        array(
                'post_type'           => 'post',
                'post_status'         => 'publish',
                'posts_per_page'      => 5,
                'orderby'             => 'modified',
                'order'               => 'DESC',
                'no_found_rows'       => true,
                'ignore_sticky_posts' => true,
        )
);
$did_you_know = new WP_Query(
        array(
                'post_type'           => 'post',
                'post_status'         => 'publish',
                'posts_per_page'      => 4,
                'no_found_rows'       => true,
                'ignore_sticky_posts' => true,
        )
);
$categories = get_categories( array( 'number' => 14, 'hide_empty' => true ) );
?>

<main id="bp-content" class="bp-front">
        <section class="bp-hero">
                <h1 class="bp-hero__title"><?php esc_html_e( 'BilgiPort’a Hoş Geldiniz', 'bilgiport' ); ?></h1>
                <p class="bp-hero__sub">
                        <?php esc_html_e( 'Açık, ortak ve herkese açık bilgi topluluğu — ansiklopedi maddeleri, video, serbest fotoğraflar ve sosyal akış bir arada.', 'bilgiport' ); ?>
                </p>
                <div class="bp-hero__search"><?php get_search_form(); ?></div>
                <ul class="bp-hero__stats">
                        <li><strong><?php echo esc_html( number_format_i18n( $stats['posts'] ) ); ?></strong> <?php esc_html_e( 'madde', 'bilgiport' ); ?></li>
                        <li><strong><?php echo esc_html( number_format_i18n( $stats['videos'] ) ); ?></strong> <?php esc_html_e( 'video', 'bilgiport' ); ?></li>
                        <li><strong><?php echo esc_html( number_format_i18n( $stats['photos'] ) ); ?></strong> <?php esc_html_e( 'fotoğraf', 'bilgiport' ); ?></li>
                        <li><strong><?php echo esc_html( number_format_i18n( $stats['statuses'] ) ); ?></strong> <?php esc_html_e( 'gönderi', 'bilgiport' ); ?></li>
                        <li><strong><?php echo esc_html( number_format_i18n( $stats['users'] ) ); ?></strong> <?php esc_html_e( 'katkıda bulunan', 'bilgiport' ); ?></li>
                </ul>
        </section>

        <section class="bp-portals" aria-label="<?php esc_attr_e( 'Portal sayfaları', 'bilgiport' ); ?>">
                <a class="bp-portal-card" href="<?php echo esc_url( bilgiport_portal_url( 'enc' ) ); ?>">
                        <span class="bp-portal-card__icon bp-dot--enc"><?php echo bilgiport_icon( 'compass', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
                        <span class="bp-portal-card__title"><?php esc_html_e( 'Ansiklopedi', 'bilgiport' ); ?></span>
                        <span class="bp-portal-card__desc"><?php esc_html_e( 'Günün maddesi, kategoriler ve arşiv', 'bilgiport' ); ?></span>
                </a>
                <a class="bp-portal-card" href="<?php echo esc_url( bilgiport_portal_url( 'search' ) ); ?>">
                        <span class="bp-portal-card__icon bp-dot--search"><?php echo bilgiport_icon( 'search', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
                        <span class="bp-portal-card__title"><?php esc_html_e( 'Ara', 'bilgiport' ); ?></span>
                        <span class="bp-portal-card__desc"><?php esc_html_e( 'Gizlilik odaklı, izlemesiz arama', 'bilgiport' ); ?></span>
                </a>
                <a class="bp-portal-card" href="<?php echo esc_url( bilgiport_portal_url( 'video' ) ); ?>">
                        <span class="bp-portal-card__icon bp-dot--video"><?php echo bilgiport_icon( 'video', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
                        <span class="bp-portal-card__title"><?php esc_html_e( 'Video', 'bilgiport' ); ?></span>
                        <span class="bp-portal-card__desc"><?php esc_html_e( 'Kategorilere göre keşfet ve izle', 'bilgiport' ); ?></span>
                </a>
                <a class="bp-portal-card" href="<?php echo esc_url( bilgiport_portal_url( 'gallery' ) ); ?>">
                        <span class="bp-portal-card__icon bp-dot--gallery"><?php echo bilgiport_icon( 'camera', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
                        <span class="bp-portal-card__title"><?php esc_html_e( 'Fotoğraflar', 'bilgiport' ); ?></span>
                        <span class="bp-portal-card__desc"><?php esc_html_e( 'Serbest lisanslı görsel galerisi', 'bilgiport' ); ?></span>
                </a>
                <a class="bp-portal-card" href="<?php echo esc_url( bilgiport_portal_url( 'social' ) ); ?>">
                        <span class="bp-portal-card__icon bp-dot--social"><?php echo bilgiport_icon( 'users', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
                        <span class="bp-portal-card__title"><?php esc_html_e( 'Sosyal', 'bilgiport' ); ?></span>
                        <span class="bp-portal-card__desc"><?php esc_html_e( 'Sade kart akışı — salt okunur', 'bilgiport' ); ?></span>
                </a>
                <a class="bp-portal-card" href="<?php echo esc_url( bilgiport_portal_url( 'editor' ) ); ?>">
                        <span class="bp-portal-card__icon bp-dot--editor"><?php echo bilgiport_icon( 'edit', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
                        <span class="bp-portal-card__title"><?php esc_html_e( 'Editör', 'bilgiport' ); ?></span>
                        <span class="bp-portal-card__desc"><?php esc_html_e( 'Kendi yazım editörünle katkı ver', 'bilgiport' ); ?></span>
                </a>
        </section>

        <div class="bp-front__grid">
                <div class="bp-front__main">
                        <section class="bp-panel bp-panel--featured">
                                <h2><?php echo bilgiport_icon( 'zap', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( 'Günün maddesi', 'bilgiport' ); ?></h2>
                                <?php if ( $featured instanceof WP_Post ) : ?>
                                        <article class="bp-featured">
                                                <?php if ( has_post_thumbnail( $featured ) ) : ?>
                                                        <a class="bp-featured__thumb" href="<?php echo esc_url( get_permalink( $featured ) ); ?>">
                                                                <?php echo get_the_post_thumbnail( $featured, 'bilgiport-card' ); ?>
                                                        </a>
                                                <?php endif; ?>
                                                <div class="bp-featured__body">
                                                        <h3><a href="<?php echo esc_url( get_permalink( $featured ) ); ?>"><?php echo esc_html( get_the_title( $featured ) ); ?></a></h3>
                                                        <p><?php echo esc_html( wp_trim_words( wp_strip_all_tags( $featured->post_content ), 40, '…' ) ); ?></p>
                                                        <a class="bp-btn bp-btn--ghost bp-btn--small" href="<?php echo esc_url( get_permalink( $featured ) ); ?>">
                                                                <?php esc_html_e( 'Maddenin tamamı', 'bilgiport' ); ?>
                                                                <?php echo bilgiport_icon( 'arrow-right', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                                        </a>
                                                </div>
                                        </article>
                                <?php else : ?>
                                        <p class="bp-empty-note"><?php esc_html_e( 'Henüz madde yok. İlk maddeyi editörle yazmak tam size göre!', 'bilgiport' ); ?></p>
                                <?php endif; ?>
                        </section>

                        <section class="bp-panel">
                                <h2><?php echo bilgiport_icon( 'eye', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( 'Popüler maddeler', 'bilgiport' ); ?></h2>
                                <?php if ( $popular->have_posts() ) : ?>
                                        <ol class="bp-numbered">
                                                <?php
                                                while ( $popular->have_posts() ) :
                                                        $popular->the_post();
                                                        ?>
                                                        <li>
                                                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                                                <span class="bp-numbered__meta"><?php echo esc_html( sprintf( '%s yorum', number_format_i18n( (int) get_comments_number() ) ) ); ?></span>
                                                        </li>
                                                <?php endwhile; ?>
                                                <?php wp_reset_postdata(); ?>
                                        </ol>
                                <?php else : ?>
                                        <p class="bp-empty-note"><?php esc_html_e( 'Popüler maddeler için henüz veri yok.', 'bilgiport' ); ?></p>
                                <?php endif; ?>
                        </section>

                        <section class="bp-panel">
                                <h2><?php echo bilgiport_icon( 'edit', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( 'Son düzenlemeler', 'bilgiport' ); ?></h2>
                                <?php if ( $recent_edits->have_posts() ) : ?>
                                        <div class="bp-rows">
                                                <?php
                                                while ( $recent_edits->have_posts() ) :
                                                        $recent_edits->the_post();
                                                        echo bilgiport_render_article_row( get_post(), false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                                                        ?>
                                                        <span class="bp-row__modified"><?php printf( esc_html__( 'düzenlendi: %s', 'bilgiport' ), esc_html( get_the_modified_date() ) ); ?></span>
                                                <?php endwhile; ?>
                                                <?php wp_reset_postdata(); ?>
                                        </div>
                                <?php else : ?>
                                        <p class="bp-empty-note"><?php esc_html_e( 'Henüz düzenlenmiş madde yok.', 'bilgiport' ); ?></p>
                                <?php endif; ?>
                        </section>
                </div>

                <div class="bp-front__side">
                        <section class="bp-panel">
                                <h2><?php echo bilgiport_icon( 'info', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( 'Biliyor musunuz?', 'bilgiport' ); ?></h2>
                                <?php if ( $did_you_know->have_posts() ) : ?>
                                        <ul class="bp-know-list">
                                                <?php
                                                while ( $did_you_know->have_posts() ) :
                                                        $did_you_know->the_post();
                                                        ?>
                                                        <li>
                                                                <a href="<?php the_permalink(); ?>"><?php echo esc_html( wp_trim_words( wp_strip_all_tags( get_the_content() ), 22, '…' ) ); ?></a>
                                                        </li>
                                                <?php endwhile; ?>
                                                <?php wp_reset_postdata(); ?>
                                        </ul>
                                <?php else : ?>
                                        <p class="bp-empty-note"><?php esc_html_e( 'Kısa bilgiler için maddeler bekleniyor.', 'bilgiport' ); ?></p>
                                <?php endif; ?>
                        </section>

                        <section class="bp-panel">
                                <h2><?php echo bilgiport_icon( 'tag', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( 'Kategoriler', 'bilgiport' ); ?></h2>
                                <?php if ( ! empty( $categories ) ) : ?>
                                        <ul class="bp-cat-index">
                                                <?php foreach ( $categories as $category ) : ?>
                                                        <li>
                                                                <a href="<?php echo esc_url( get_category_link( $category ) ); ?>"><?php echo esc_html( $category->name ); ?></a>
                                                                <span class="bp-cat-index__count"><?php echo esc_html( number_format_i18n( $category->count ) ); ?></span>
                                                        </li>
                                                <?php endforeach; ?>
                                        </ul>
                                <?php else : ?>
                                        <p class="bp-empty-note"><?php esc_html_e( 'Kategori bulunamadı.', 'bilgiport' ); ?></p>
                                <?php endif; ?>
                        </section>

                        <section class="bp-panel bp-panel--quick">
                                <h2><?php echo bilgiport_icon( 'compass', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( 'Hızlı bağlantılar', 'bilgiport' ); ?></h2>
                                <ul class="bp-quick-links">
                                        <li><a href="<?php echo esc_url( bilgiport_random_url() ); ?>"><?php echo bilgiport_icon( 'refresh', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( 'Rastgele madde', 'bilgiport' ); ?></a></li>
                                        <li><a href="<?php echo esc_url( bilgiport_portal_url( 'editor' ) ); ?>"><?php echo bilgiport_icon( 'edit', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( 'Editörde madde yaz', 'bilgiport' ); ?></a></li>
                                        <li><a href="<?php echo esc_url( bilgiport_portal_url( 'video' ) ); ?>"><?php echo bilgiport_icon( 'video', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( 'Video keşfet', 'bilgiport' ); ?></a></li>
                                        <li><a href="<?php echo esc_url( bilgiport_portal_url( 'gallery' ) ); ?>"><?php echo bilgiport_icon( 'camera', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( 'Galeriye göz at', 'bilgiport' ); ?></a></li>
                                </ul>
                        </section>

                        <?php if ( is_active_sidebar( 'bp-home' ) ) : ?>
                                <aside class="bp-widgets"><?php dynamic_sidebar( 'bp-home' ); ?></aside>
                        <?php endif; ?>
                </div>
        </div>
</main>

<?php
get_footer();
