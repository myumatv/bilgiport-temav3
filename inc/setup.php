<?php
/**
 * Tema kurulumu, varlık (asset) yükleme, etkinleştirme ve çeviri desteği.
 *
 * @package BilgiPort
 */

if ( ! defined( 'ABSPATH' ) ) {
        exit;
}

/**
 * Tema özelliklerini tanımlar.
 */
function bilgiport_setup(): void {
        load_theme_textdomain( 'bilgiport', BILGIPORT_DIR . '/languages' );

        add_theme_support( 'automatic-feed-links' );
        add_theme_support( 'title-tag' );
        add_theme_support( 'post-thumbnails' );
        add_theme_support( 'responsive-embeds' );
        add_theme_support( 'align-wide' );
        add_theme_support( 'customize-selective-refresh-widgets' );
        add_theme_support(
                'html5',
                array( 'search-form', 'gallery', 'caption', 'style', 'script' )
        );

        // Yorum sistemi temadan tamamen kaldırıldı.
        remove_post_type_support( 'post', 'comments' );
        remove_post_type_support( 'post', 'trackbacks' );
        add_theme_support(
                'custom-logo',
                array(
                        'height'      => 64,
                        'width'       => 64,
                        'flex-height' => true,
                        'flex-width'  => true,
                )
        );

        register_nav_menus(
                array(
                        'primary' => __( 'Ana menü', 'bilgiport' ),
                )
        );

        add_image_size( 'bilgiport-card', 640, 360, true );
        add_image_size( 'bilgiport-photo', 900, 9999, false );

        $GLOBALS['content_width'] = 1200;
}
add_action( 'after_setup_theme', 'bilgiport_setup' );

/**
 * Sayfanın hangi "portal bölümüne" ait olduğunu belirler.
 *
 * @return string enc|search|video|gallery|social|editor
 */
function bilgiport_section(): string {
        if (
                is_page_template( 'page-templates/tpl-videos.php' )
                || is_singular( 'bilgiport_video' )
                || is_post_type_archive( 'bilgiport_video' )
                || is_tax( 'bilgiport_video_cat' )
        ) {
                return 'video';
        }

        if (
                is_page_template( 'page-templates/tpl-gallery.php' )
                || is_singular( 'bilgiport_photo' )
                || is_post_type_archive( 'bilgiport_photo' )
                || is_tax( 'bilgiport_photo_cat' )
        ) {
                return 'gallery';
        }

        if (
                is_page_template( 'page-templates/tpl-social.php' )
                || is_singular( 'bilgiport_status' )
                || is_post_type_archive( 'bilgiport_status' )
                || is_tax( 'bilgiport_status_tag' )
        ) {
                return 'social';
        }

        if ( is_page_template( 'page-templates/tpl-editor.php' ) ) {
                return 'editor';
        }

        if ( is_search() ) {
                return 'search';
        }

        return 'enc';
}

/**
 * Bölüm sınıfını <body> etiketine ekler (bölümlere kendi kimliği verilir).
 *
 * @param string[] $classes Mevcut sınıflar.
 * @return string[] Yeni sınıflar.
 */
function bilgiport_body_classes( array $classes ): array {
        $classes[] = 'bp-' . bilgiport_section();

        return $classes;
}
add_filter( 'body_class', 'bilgiport_body_classes' );

/**
 * Yorumları her düzeyde kapatır (tema yorum içermez).
 *
 * @return bool Her zaman false.
 */
function bilgiport_comments_off(): bool {
        return false;
}
add_filter( 'comments_open', 'bilgiport_comments_off', 20 );
add_filter( 'pings_open', 'bilgiport_comments_off', 20 );

/** Yorum beslemesini gizle. */
add_filter( 'feed_links_show_comments_feed', '__return_false' );
add_filter( 'feed_links_extra_show_comment_feed', '__return_false' );

/**
 * Yorum yönetimini yönetim panelinden de kaldırır (tema yorum içermez).
 */
function bilgiport_remove_comment_admin(): void {
        remove_menu_page( 'edit-comments.php' );
}
add_action( 'admin_menu', 'bilgiport_remove_comment_admin', 999 );

/**
 * Yönetici çubuğundan yorum düğümünü kaldırır.
 *
 * @param WP_Admin_Bar $wp_admin_bar Yönetici çubuğu.
 */
function bilgiport_remove_comment_admin_bar( WP_Admin_Bar $wp_admin_bar ): void {
        $wp_admin_bar->remove_node( 'comments' );
}
add_action( 'admin_bar_menu', 'bilgiport_remove_comment_admin_bar', 999 );

/**
 * Tema yazı tipleri: Noto Sans (varsayılan, çok dilli — Türkçe dahil) ve
 * yedekler: Inter, Aleo, Open Sans.
 */
function bilgiport_enqueue_fonts(): void {
        wp_enqueue_style(
                'bilgiport-fonts',
                'https://fonts.googleapis.com/css2?family=Noto+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&family=Aleo:wght@400;600;700&family=Open+Sans:wght@400;500;600;700&display=swap',
                array(),
                null
        );
}
add_action( 'wp_enqueue_scripts', 'bilgiport_enqueue_fonts', 5 );

/**
 * Google Fonts için ön bağlantı ipuçları.
 *
 * @param array  $urls          URL listesi.
 * @param string $relation_type İlişki türü.
 * @return string[] Yeni liste.
 */
function bilgiport_font_resource_hints( array $urls, string $relation_type ): array {
        if ( 'preconnect' === $relation_type ) {
                $urls[] = array(
                        'href' => 'https://fonts.gstatic.com',
                        'crossorigin',
                );
        }

        return $urls;
}
add_filter( 'wp_resource_hints', 'bilgiport_font_resource_hints', 10, 2 );

/**
 * Ön yüz varlıklarını yükler.
 */
function bilgiport_enqueue_assets(): void {
        wp_enqueue_style( 'bilgiport-style', get_stylesheet_uri(), array( 'bilgiport-fonts' ), BILGIPORT_VERSION );
        wp_add_inline_style( 'bilgiport-style', bilgiport_customizer_css() );

        $section_css = array(
                'enc'     => 'encyclopedia.css',
                'search'  => 'search.css',
                'video'   => 'videos.css',
                'gallery' => 'gallery.css',
                'social'  => 'social.css',
                'editor'  => 'editor.css',
        );

        $section = bilgiport_section();
        wp_enqueue_style(
                'bilgiport-section',
                BILGIPORT_URI . '/assets/css/' . ( $section_css[ $section ] ?? 'encyclopedia.css' ),
                array( 'bilgiport-style' ),
                BILGIPORT_VERSION
        );

        wp_enqueue_script( 'bilgiport-main', BILGIPORT_URI . '/assets/js/main.js', array(), BILGIPORT_VERSION, true );

        $features = bilgiport_features();

        wp_localize_script(
                'bilgiport-main',
                'bilgiportData',
                array(
                        'editorUrl'   => esc_url_raw( bilgiport_editor_url() ),
                        'randomUrl'   => esc_url_raw( home_url( '/?bilgiport_random=1' ) ),
                        'isLoggedIn'  => is_user_logged_in(),
                        'liveSearch'  => ! empty( $features['live_search'] ),
                        'authorCard'  => ! empty( $features['author_card'] ),
                        'searchUrl'   => esc_url_raw( rest_url( 'bilgiport/v1/search' ) ),
                        'searchPage'  => esc_url_raw( home_url( '/' ) ),
                        'i18n'        => array(
                                'copied'     => __( 'Bağlantı kopyalandı', 'bilgiport' ),
                                'copyFailed' => __( 'Kopyalanamadı', 'bilgiport' ),
                                'searching'  => __( 'Aranıyor…', 'bilgiport' ),
                                'noResults'  => __( 'Sonuç bulunamadı', 'bilgiport' ),
                                'viewAll'    => __( 'Tüm sonuçları gör', 'bilgiport' ),
                        ),
                )
        );

        if ( 'editor' === $section && is_user_logged_in() && current_user_can( 'edit_posts' ) ) {
                if ( current_user_can( 'upload_files' ) ) {
                        wp_enqueue_media();
                }

                wp_enqueue_script(
                        'bilgiport-editor',
                        BILGIPORT_URI . '/assets/js/editor.js',
                        array( 'bilgiport-main' ),
                        BILGIPORT_VERSION,
                        true
                );
                wp_localize_script( 'bilgiport-editor', 'bilgiportEditor', bilgiport_editor_config() );
        }
}
add_action( 'wp_enqueue_scripts', 'bilgiport_enqueue_assets' );

/**
 * Tema özellik anahtarları (Uma Panel > Tema Ayarları'ndan yönetilir).
 *
 * @return array{live_search:bool,author_card:bool,post_nav:bool}
 */
function bilgiport_features(): array {
        $features = get_option(
                'bilgiport_features',
                array(
                        'live_search' => 1,
                        'author_card' => 1,
                        'post_nav'    => 1,
                )
        );

        return wp_parse_args(
                is_array( $features ) ? $features : array(),
                array(
                        'live_search' => 1,
                        'author_card' => 1,
                        'post_nav'    => 1,
                )
        );
}

/**
 * Özet uzunluğu.
 *
 * @return int Kelime sayısı.
 */
function bilgiport_excerpt_length(): int {
        return 38;
}
add_filter( 'excerpt_length', 'bilgiport_excerpt_length' );

/**
 * Özet sonu.
 *
 * @return string Sonek.
 */
function bilgiport_excerpt_more(): string {
        return '…';
}
add_filter( 'excerpt_more', 'bilgiport_excerpt_more' );

/**
 * Tema etkinleştirildiğinde portal sayfalarını, menüyü oluşturur ve kalıcı
 * bağlantıları temizler.
 */
function bilgiport_after_switch_theme(): void {
        bilgiport_ensure_pages();
        bilgiport_ensure_menu();
        flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'bilgiport_after_switch_theme' );

/**
 * Şablon dosyasına göre sayfa ID bulur (statik önbellekli).
 *
 * @param string $template Şablon yolu, örn. page-templates/tpl-videos.php.
 * @return int Sayfa ID, yoksa 0.
 */
function bilgiport_page_id_by_template( string $template ): int {
        static $cache = array();

        if ( isset( $cache[ $template ] ) ) {
                return $cache[ $template ];
        }

        $cache[ $template ] = 0;

        $query = new WP_Query(
                array(
                        'post_type'      => 'page',
                        'post_status'    => 'publish',
                        'posts_per_page' => 1,
                        'fields'         => 'ids',
                        'no_found_rows'  => true,
                        'meta_key'       => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
                        'meta_value'     => $template, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
                )
        );

        if ( ! empty( $query->posts ) ) {
                $cache[ $template ] = (int) $query->posts[0];
        }

        return $cache[ $template ];
}

/**
 * Eksik sayfaları oluşturur.
 *
 * Video / fotoğraf / sosyal portalları, özel içerik tipi arşivleri
 * ( /video, /foto, /sosyal ) üzerinden sunulur; bu adreslerle çakışacak
 * sayfalar bilinçli olarak oluşturulmaz. Yalnızca yazım editörü sayfası
 * oluşturulur (şablon gerektirir).
 */
function bilgiport_ensure_pages(): void {
        $pages = array(
                'page-templates/tpl-editor.php' => array(
                        'title' => __( 'Yazım Editörü', 'bilgiport' ),
                        'slug'  => 'yazim-editoru',
                ),
        );

        foreach ( $pages as $template => $args ) {
                if ( bilgiport_page_id_by_template( $template ) ) {
                        continue;
                }

                $page_id = wp_insert_post(
                        array(
                                'post_title'   => $args['title'],
                                'post_name'    => $args['slug'],
                                'post_status'  => 'publish',
                                'post_type'    => 'page',
                                'post_content' => '',
                        )
                );

                if ( $page_id && ! is_wp_error( $page_id ) ) {
                        update_post_meta( $page_id, '_wp_page_template', $template );
                }
        }
}

/**
 * Ana menüyü oluşturur ve konuma atar.
 */
function bilgiport_ensure_menu(): void {
        $menu_name = 'BilgiPort';
        $menu      = wp_get_nav_menu_object( $menu_name );

        if ( ! $menu ) {
                $menu_id = wp_create_nav_menu( $menu_name );
                if ( is_wp_error( $menu_id ) ) {
                        return;
                }

                $items = array(
                        array( 'label' => __( 'Ana Sayfa', 'bilgiport' ), 'url' => home_url( '/' ) ),
                        array( 'label' => __( 'Video', 'bilgiport' ), 'url' => bilgiport_portal_url( 'video' ) ),
                        array( 'label' => __( 'Fotoğraflar', 'bilgiport' ), 'url' => bilgiport_portal_url( 'gallery' ) ),
                        array( 'label' => __( 'Sosyal', 'bilgiport' ), 'url' => bilgiport_portal_url( 'social' ) ),
                        array( 'label' => __( 'Rastgele Madde', 'bilgiport' ), 'url' => home_url( '/?bilgiport_random=1' ) ),
                        array( 'label' => __( 'Editör', 'bilgiport' ), 'url' => bilgiport_editor_url() ),
                );

                foreach ( $items as $item ) {
                        if ( '' === $item['url'] ) {
                                continue;
                        }

                        wp_update_nav_menu_item(
                                $menu_id,
                                0,
                                array(
                                        'menu-item-title'     => $item['label'],
                                        'menu-item-url'       => $item['url'],
                                        'menu-item-type'      => 'custom',
                                        'menu-item-status'    => 'publish',
                                )
                        );
                }

                $menu = (object) array( 'term_id' => $menu_id );
        }

        $locations              = get_theme_mod( 'nav_menu_locations', array() );
        $locations['primary']   = $menu->term_id;
        set_theme_mod( 'nav_menu_locations', $locations );
}

/**
 * en_US yerelinde Türkçe dizgeleri İngilizceye çevirmek için çeviri
 * dosyasını elle yükler (WP bu yereli varsayılan olarak atlayabilir).
 */
function bilgiport_load_en_us_textdomain(): void {
        if ( 'en_US' !== determine_locale() ) {
                return;
        }

        if ( is_textdomain_loaded( 'bilgiport' ) ) {
                return;
        }

        $mofile = BILGIPORT_DIR . '/languages/bilgiport-en_US.mo';
        if ( file_exists( $mofile ) ) {
                load_textdomain( 'bilgiport', $mofile );
        }
}
add_action( 'init', 'bilgiport_load_en_us_textdomain', 1 );
