<?php
/**
 * Uma Panel: BilgiPort tema yönetim merkezi.
 *
 * Menüler: Hoşgeldiniz, Tema Ayarları, Şablonlar, Editör, Araçlar, Eklenti,
 * Tema Tercüme, Sistem Raporu.
 *
 * @package BilgiPort
 */

if ( ! defined( 'ABSPATH' ) ) {
        exit;
}

/**
 * Uma Panel menüsünü kaydeder.
 */
function bilgiport_uma_menu(): void {
        $cap = 'edit_theme_options';

        add_menu_page(
                __( 'Uma Panel', 'bilgiport' ),
                __( 'Uma Panel', 'bilgiport' ),
                $cap,
                'uma-panel',
                'bilgiport_uma_page_welcome',
                'dashicons-admin-customizer',
                3
        );

        $pages = array(
                'uma-panel'          => __( 'Hoşgeldiniz', 'bilgiport' ),
                'uma-panel-ayarlar'  => __( 'Tema Ayarları', 'bilgiport' ),
                'uma-panel-sablonlar' => __( 'Şablonlar', 'bilgiport' ),
                'uma-panel-editor'   => __( 'Editör', 'bilgiport' ),
                'uma-panel-araclar'  => __( 'Araçlar', 'bilgiport' ),
                'uma-panel-eklenti'  => __( 'Eklenti', 'bilgiport' ),
                'uma-panel-tercume'  => __( 'Tema Tercüme', 'bilgiport' ),
                'uma-panel-sistem'   => __( 'Sistem Raporu', 'bilgiport' ),
        );

        $renderers = array(
                'uma-panel-ayarlar'  => 'bilgiport_uma_page_settings',
                'uma-panel-sablonlar' => 'bilgiport_uma_page_templates',
                'uma-panel-editor'   => 'bilgiport_uma_page_editor',
                'uma-panel-araclar'  => 'bilgiport_uma_page_tools',
                'uma-panel-eklenti'  => 'bilgiport_uma_page_plugins',
                'uma-panel-tercume'  => 'bilgiport_uma_page_translation',
                'uma-panel-sistem'   => 'bilgiport_uma_page_system',
        );

        foreach ( $pages as $slug => $title ) {
                if ( 'uma-panel' === $slug ) {
                        continue;
                }

                add_submenu_page(
                        'uma-panel',
                        $title,
                        $title,
                        $cap,
                        $slug,
                        $renderers[ $slug ] ?? 'bilgiport_uma_page_welcome'
                );
        }
}
add_action( 'admin_menu', 'bilgiport_uma_menu' );

/* =========================================================
   Ayarlar
   ========================================================= */

/**
 * Uma Panel ayarlarını kaydeder.
 */
function bilgiport_uma_register_settings(): void {
        register_setting(
                'bilgiport_uma',
                'bilgiport_features',
                array(
                        'sanitize_callback' => 'bilgiport_uma_sanitize_features',
                        'default'           => array(
                                'live_search' => 1,
                                'author_card' => 1,
                                'post_nav'    => 1,
                        ),
                )
        );

        register_setting(
                'bilgiport_uma',
                'bilgiport_uma_colors',
                array( 'sanitize_callback' => 'bilgiport_uma_sanitize_colors' )
        );

        register_setting(
                'bilgiport_uma',
                'bilgiport_uma_limit',
                array( 'sanitize_callback' => 'bilgiport_uma_sanitize_limit' )
        );

        register_setting(
                'bilgiport_uma_editor',
                'bilgiport_editor_options',
                array( 'sanitize_callback' => 'bilgiport_uma_sanitize_editor' )
        );
}
add_action( 'admin_init', 'bilgiport_uma_register_settings' );

/**
 * Özellik anahtarlarını temizler.
 *
 * @param mixed $value Girdi.
 * @return array Temiz özellikler.
 */
function bilgiport_uma_sanitize_features( $value ): array {
        $value = is_array( $value ) ? $value : array();

        return array(
                'live_search' => empty( $value['live_search'] ) ? 0 : 1,
                'author_card' => empty( $value['author_card'] ) ? 0 : 1,
                'post_nav'    => empty( $value['post_nav'] ) ? 0 : 1,
        );
}

/**
 * Vurgu renklerini hem seçenek olarak kaydeder hem de Customizer
 * theme_mod değerlerine yazar (iki arayüz senkron kalır).
 *
 * @param mixed $value Girdi.
 * @return array Temiz renkler.
 */
function bilgiport_uma_sanitize_colors( $value ): array {
        $map = array(
                'enc'     => array( 'bilgiport_enc_accent', '#3366cc' ),
                'search'  => array( 'bilgiport_search_accent', '#fb542b' ),
                'video'   => array( 'bilgiport_video_accent', '#ff0033' ),
                'gallery' => array( 'bilgiport_gallery_accent', '#0aa06e' ),
                'social'  => array( 'bilgiport_social_accent', '#858afa' ),
                'editor'  => array( 'bilgiport_editor_accent', '#1a73e8' ),
        );

        $value = is_array( $value ) ? $value : array();

        foreach ( $map as $key => $conf ) {
                $color = isset( $value[ $key ] ) ? sanitize_hex_color( (string) $value[ $key ] ) : null;
                set_theme_mod( $conf[0], $color ?: $conf[1] );
        }

        return $value;
}

/**
 * Sosyal karakter sınırını theme_mod'a yazar.
 *
 * @param mixed $value Girdi.
 * @return int Temiz sınır.
 */
function bilgiport_uma_sanitize_limit( $value ): int {
        $limit = bilgiport_sanitize_char_limit( $value );
        set_theme_mod( 'bilgiport_status_limit', $limit );

        return $limit;
}

/**
 * Editör varsayılanlarını temizler.
 *
 * @param mixed $value Girdi.
 * @return array Temiz seçenekler.
 */
function bilgiport_uma_sanitize_editor( $value ): array {
        $value = is_array( $value ) ? $value : array();

        $fonts = array(
                'Noto Sans',
                'Inter',
                'Aleo',
                'Open Sans',
                'Georgia',
                'Times New Roman',
                'Arial',
                'Verdana',
                'Trebuchet MS',
                'Courier New',
                'system-ui',
        );

        $font = sanitize_text_field( (string) ( $value['font'] ?? 'Noto Sans' ) );

        $sizes     = array( '10pt', '11pt', '12pt', '14pt', '16pt', '18pt', '24pt', '32pt', '48pt' );
        $size      = sanitize_text_field( (string) ( $value['size'] ?? '12pt' ) );
        $autosave  = isset( $value['autosave'] ) ? absint( $value['autosave'] ) : 20;

        return array(
                'font'     => in_array( $font, $fonts, true ) ? $font : 'Noto Sans',
                'size'     => in_array( $size, $sizes, true ) ? $size : '12pt',
                'autosave' => min( 120, max( 5, $autosave ?: 20 ) ),
        );
}

/* =========================================================
   Ortak görünüm
   ========================================================= */

/**
 * Uma Panel yönetici stillerini çıktılar.
 */
function bilgiport_uma_admin_css(): void {
        echo '<style>
        .bp-uma-wrap { max-width: 1040px; }
        .bp-uma-wrap h1 { display: flex; align-items: center; gap: 10px; }
        .bp-uma-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: 14px; margin-top: 16px; }
        .bp-uma-card { background: #fff; border: 1px solid #dcdcde; border-radius: 10px; padding: 16px; }
        .bp-uma-card h3 { margin: 0 0 6px; display: flex; align-items: center; gap: 8px; }
        .bp-uma-card p { margin: 0; color: #50575e; font-size: 13px; }
        .bp-uma-card .dashicons { color: #3858e9; }
        .bp-uma-table { margin-top: 14px; }
        .bp-uma-table th { width: 320px; font-weight: 600; }
        .bp-uma-badge { display: inline-block; padding: 2px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; }
        .bp-uma-badge--ok { background: #edfaef; color: #116929; }
        .bp-uma-badge--warn { background: #fcf0f1; color: #8a2424; }
        .bp-uma-dot { display: inline-block; width: 10px; height: 10px; border-radius: 50%; margin-right: 8px; }
        .bp-uma-dot--ok { background: #68de7c; }
        .bp-uma-dot--warn { background: #f0b840; }
        .bp-uma-colors { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 12px; }
        .bp-uma-colors label { display: flex; align-items: center; gap: 10px; font-weight: 600; }
        .bp-uma-colors input[type=color] { width: 46px; height: 34px; padding: 2px; }
        .bp-uma-quicklinks { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 14px; }
        .bp-uma-note { color: #50575e; font-size: 13px; }
        </style>';
}
add_action( 'admin_head', 'bilgiport_uma_admin_css' );

/**
 * Sayfa üst ortak başlık.
 *
 * @param string $title   Başlık.
 * @param string $icon    Dashicons sınıfı.
 * @param string $lead    Alt açıklama.
 */
function bilgiport_uma_header( string $title, string $icon, string $lead ): void {
        printf(
                '<div class="bp-uma-wrap"><h1><span class="dashicons dashicons-%1$s"></span> %2$s</h1><p class="bp-uma-note">%3$s</p>',
                esc_attr( $icon ),
                esc_html( $title ),
                esc_html( $lead )
        );
}

/**
 * Sayfa alt kapanışı.
 */
function bilgiport_uma_footer(): void {
        echo '</div>';
}

/**
 * Şablon dosyalarının kullanım durumlarını toplar.
 *
 * @return array<int,array{file:string,title:string,used:string,badge:string,badgeType:string}>
 */
function bilgiport_uma_templates(): array {
        $editor_page_id = bilgiport_page_id_by_template( 'page-templates/tpl-editor.php' );

        return array(
                array(
                        'file'  => 'front-page.php',
                        'title' => __( 'Ansiklopedi ana sayfası (Wikipedia/Grokipedia tarzı)', 'bilgiport' ),
                        'used'  => __( 'Site ön yüzü (Ayarlar > Okuma)', 'bilgiport' ),
                        'badge' => __( 'Otomatik', 'bilgiport' ),
                        'badgeType' => 'ok',
                ),
                array(
                        'file'  => 'single.php',
                        'title' => __( 'Tekil madde şablonu (içindekiler + önceki/sonraki)', 'bilgiport' ),
                        'used'  => __( 'Tüm standart yazılar', 'bilgiport' ),
                        'badge' => __( 'Otomatik', 'bilgiport' ),
                        'badgeType' => 'ok',
                ),
                array(
                        'file'  => 'single-bilgiport_video.php',
                        'title' => __( 'Tekil video şablonu (koyu tema, youtube-nocookie)', 'bilgiport' ),
                        'used'  => __( 'Video içerik tipi', 'bilgiport' ),
                        'badge' => __( 'Otomatik', 'bilgiport' ),
                        'badgeType' => 'ok',
                ),
                array(
                        'file'  => 'single-bilgiport_photo.php',
                        'title' => __( 'Tekil fotoğraf şablonu (tam boyut + lisans)', 'bilgiport' ),
                        'used'  => __( 'Fotoğraf içerik tipi', 'bilgiport' ),
                        'badge' => __( 'Otomatik', 'bilgiport' ),
                        'badgeType' => 'ok',
                ),
                array(
                        'file'  => 'single-bilgiport_status.php',
                        'title' => __( 'Tekil sosyal gönderisi şablonu', 'bilgiport' ),
                        'used'  => __( 'Sosyal içerik tipi', 'bilgiport' ),
                        'badge' => __( 'Otomatik', 'bilgiport' ),
                        'badgeType' => 'ok',
                ),
                array(
                        'file'  => 'archive.php',
                        'title' => __( 'Arşiv şablonu (/video, /foto, /sosyal, kategori/etiket)', 'bilgiport' ),
                        'used'  => __( 'İçerik tipi arşivleri ve taksonomiler', 'bilgiport' ),
                        'badge' => __( 'Otomatik', 'bilgiport' ),
                        'badgeType' => 'ok',
                ),
                array(
                        'file'  => 'search.php',
                        'title' => __( 'Arama sonuçları (Brave tarzı)', 'bilgiport' ),
                        'used'  => __( '?s= sorguları', 'bilgiport' ),
                        'badge' => __( 'Otomatik', 'bilgiport' ),
                        'badgeType' => 'ok',
                ),
                array(
                        'file'  => 'page-templates/tpl-editor.php',
                        'title' => __( 'Yazım Editörü sayfa şablonu (Docs tarzı araç çubuğu)', 'bilgiport' ),
                        'used'  => $editor_page_id ? get_permalink( $editor_page_id ) : __( 'Sayfa henüz oluşturulmadı', 'bilgiport' ),
                        'badge' => $editor_page_id ? __( 'Etkin', 'bilgiport' ) : __( 'Eksik', 'bilgiport' ),
                        'badgeType' => $editor_page_id ? 'ok' : 'warn',
                ),
                array(
                        'file'  => 'page-templates/tpl-videos.php',
                        'title' => __( 'Video portalı sayfa şablonu (yedek)', 'bilgiport' ),
                        'used'  => __( 'Yedek: /video arşivi etkin', 'bilgiport' ),
                        'badge' => __( 'Yedek', 'bilgiport' ),
                        'badgeType' => 'ok',
                ),
                array(
                        'file'  => 'page-templates/tpl-gallery.php',
                        'title' => __( 'Fotoğraf portalı sayfa şablonu (yedek)', 'bilgiport' ),
                        'used'  => __( 'Yedek: /foto arşivi etkin', 'bilgiport' ),
                        'badge' => __( 'Yedek', 'bilgiport' ),
                        'badgeType' => 'ok',
                ),
                array(
                        'file'  => 'page-templates/tpl-social.php',
                        'title' => __( 'Sosyal portal sayfa şablonu (yedek)', 'bilgiport' ),
                        'used'  => __( 'Yedek: /sosyal arşivi etkin', 'bilgiport' ),
                        'badge' => __( 'Yedek', 'bilgiport' ),
                        'badgeType' => 'ok',
                ),
        );
}

/* =========================================================
   Sayfalar
   ========================================================= */

/**
 * Hoşgeldiniz sayfası.
 */
function bilgiport_uma_page_welcome(): void {
        bilgiport_uma_header(
                __( 'Uma Panel — Hoşgeldiniz', 'bilgiport' ),
                'admin-customizer',
                sprintf(
                        /* translators: 1: tema adı, 2: sürüm. */
                        __( 'BilgiPort %2$s etkin. Beş portal (ansiklopedi, arama, video, fotoğraf, sosyal) ve kendi yazım editörüyle geliyor.', 'bilgiport' ),
                        'BilgiPort',
                        esc_html( BILGIPORT_VERSION )
                )
        );
        ?>
        <div class="bp-uma-grid">
                <div class="bp-uma-card">
                        <h3><span class="dashicons dashicons-welcome-view-site"></span> Ansiklopedi</h3>
                        <p><?php esc_html_e( 'Wikipedia tarzı madde düzeni, içindekiler tablosu, rastgele madde bağlantısı.', 'bilgiport' ); ?></p>
                </div>
                <div class="bp-uma-card">
                        <h3><span class="dashicons dashicons-search"></span> Canlı Arama</h3>
                        <p><?php esc_html_e( 'Yazarken anında öneri: REST tabanlı canlı arama paneli.', 'bilgiport' ); ?></p>
                </div>
                <div class="bp-uma-card">
                        <h3><span class="dashicons dashicons-video-alt3"></span> Video</h3>
                        <p><?php esc_html_e( 'Koyu tema, izleme sayacı, gizlilik odaklı gömme.', 'bilgiport' ); ?></p>
                </div>
                <div class="bp-uma-card">
                        <h3><span class="dashicons dashicons-format-gallery"></span> Fotoğraf</h3>
                        <p><?php esc_html_e( 'Pixabay tarzı masonry galeri, lightbox ve indirme.', 'bilgiport' ); ?></p>
                </div>
                <div class="bp-uma-card">
                        <h3><span class="dashicons dashicons-format-status"></span> Sosyal</h3>
                        <p><?php esc_html_e( 'Salt okunur akış; sade kart görünümü, yazar hover kartları.', 'bilgiport' ); ?></p>
                </div>
                <div class="bp-uma-card">
                        <h3><span class="dashicons dashicons-edit-page"></span> Yazım Editörü</h3>
                        <p><?php esc_html_e( 'Docs tarzı araç çubuğu, Markdown kısayolları, yerel taslak.', 'bilgiport' ); ?></p>
                </div>
                <div class="bp-uma-card">
                        <h3><span class="dashicons dashicons-businessperson"></span> Profil</h3>
                        <p><?php esc_html_e( '128×128 profil görseli yükleme (GIF/WebP/JXL) ve sosyal bağlantılar.', 'bilgiport' ); ?></p>
                </div>
                <div class="bp-uma-card">
                        <h3><span class="dashicons dashicons-translation"></span> Çok Dilli</h3>
                        <p><?php esc_html_e( 'Noto Sans varsayılan yazı tipi; Inter, Aleo, Open Sans yedekleri.', 'bilgiport' ); ?></p>
                </div>
        </div>

        <div class="bp-uma-quicklinks">
                <a class="button button-primary" href="<?php echo esc_url( admin_url( 'admin.php?page=uma-panel-sistem' ) ); ?>"><?php esc_html_e( 'Sistem Raporu', 'bilgiport' ); ?></a>
                <a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=uma-panel-ayarlar' ) ); ?>"><?php esc_html_e( 'Tema Ayarları', 'bilgiport' ); ?></a>
                <a class="button" href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>"><?php esc_html_e( 'Customizer', 'bilgiport' ); ?></a>
                <a class="button" href="<?php echo esc_url( bilgiport_editor_url() ); ?>"><?php esc_html_e( 'Yazım Editörünü aç', 'bilgiport' ); ?></a>
                <a class="button" href="<?php echo esc_url( home_url( '/?bilgiport_random=1' ) ); ?>"><?php esc_html_e( 'Rastgele madde', 'bilgiport' ); ?></a>
        </div>
        <?php
        bilgiport_uma_footer();
}

/**
 * Tema Ayarları sayfası.
 */
function bilgiport_uma_page_settings(): void {
        $features = bilgiport_features();
        $limit    = bilgiport_sanitize_char_limit( get_theme_mod( 'bilgiport_status_limit', 500 ) );
        $colors   = array(
                'enc'     => array( 'bilgiport_enc_accent', '#3366cc', __( 'Ansiklopedi vurgusu', 'bilgiport' ) ),
                'search'  => array( 'bilgiport_search_accent', '#fb542b', __( 'Arama vurgusu', 'bilgiport' ) ),
                'video'   => array( 'bilgiport_video_accent', '#ff0033', __( 'Video vurgusu', 'bilgiport' ) ),
                'gallery' => array( 'bilgiport_gallery_accent', '#0aa06e', __( 'Galeri vurgusu', 'bilgiport' ) ),
                'social'  => array( 'bilgiport_social_accent', '#858afa', __( 'Sosyal vurgusu', 'bilgiport' ) ),
                'editor'  => array( 'bilgiport_editor_accent', '#1a73e8', __( 'Editör vurgusu', 'bilgiport' ) ),
        );

        bilgiport_uma_header(
                __( 'Tema Ayarları', 'bilgiport' ),
                'admin-generic',
                __( 'Özellik anahtarları, bölüm vurgu renkleri ve sosyal karakter sınırı. Customizer ile aynı değerler paylaşılır.', 'bilgiport' )
        );
        ?>
        <form method="post" action="options.php">
                <?php settings_fields( 'bilgiport_uma' ); ?>
                <table class="form-table bp-uma-table" role="presentation">
                        <tr>
                                <th scope="row"><?php esc_html_e( 'Özellikler', 'bilgiport' ); ?></th>
                                <td>
                                        <label style="display:block; margin-bottom:8px;">
                                                <input type="checkbox" name="bilgiport_features[live_search]" value="1" <?php checked( ! empty( $features['live_search'] ) ); ?> />
                                                <?php esc_html_e( 'Canlı arama önerileri', 'bilgiport' ); ?>
                                        </label>
                                        <label style="display:block; margin-bottom:8px;">
                                                <input type="checkbox" name="bilgiport_features[author_card]" value="1" <?php checked( ! empty( $features['author_card'] ) ); ?> />
                                                <?php esc_html_e( 'Yazar hover kartı (onaylı yazar rozeti, bilgi, web bağlantısı)', 'bilgiport' ); ?>
                                        </label>
                                        <label style="display:block;">
                                                <input type="checkbox" name="bilgiport_features[post_nav]" value="1" <?php checked( ! empty( $features['post_nav'] ) ); ?> />
                                                <?php esc_html_e( 'İçeriklerde Önceki / Sonraki gezinmesi', 'bilgiport' ); ?>
                                        </label>
                                </td>
                        </tr>
                        <tr>
                                <th scope="row"><?php esc_html_e( 'Bölüm vurgu renkleri', 'bilgiport' ); ?></th>
                                <td>
                                        <div class="bp-uma-colors">
                                                <?php foreach ( $colors as $key => $conf ) : ?>
                                                        <label>
                                                                <input type="color" name="bilgiport_uma_colors[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( sanitize_hex_color( get_theme_mod( $conf[0], $conf[1] ) ) ?: $conf[1] ); ?>" />
                                                                <?php echo esc_html( $conf[2] ); ?>
                                                        </label>
                                                <?php endforeach; ?>
                                        </div>
                                </td>
                        </tr>
                        <tr>
                                <th scope="row"><label for="bilgiport_uma_limit"><?php esc_html_e( 'Sosyal gönderi karakter sınırı', 'bilgiport' ); ?></label></th>
                                <td>
                                        <input type="number" id="bilgiport_uma_limit" name="bilgiport_uma_limit" value="<?php echo esc_attr( (string) $limit ); ?>" min="80" max="2000" step="10" class="small-text" />
                                        <p class="description"><?php esc_html_e( '80–2000 arası (varsayılan 500).', 'bilgiport' ); ?></p>
                                </td>
                        </tr>
                </table>
                <?php submit_button(); ?>
        </form>
        <?php
        bilgiport_uma_footer();
}

/**
 * Şablonlar sayfası.
 */
function bilgiport_uma_page_templates(): void {
        bilgiport_uma_header(
                __( 'Şablonlar', 'bilgiport' ),
                'layout',
                __( 'Tema şablon dosyaları ve kullanım durumları. Sayfa şablonları Yaz > Sayfa > Şablon seçiminden atanır.', 'bilgiport' )
        );
        ?>
        <table class="widefat striped bp-uma-table">
                <thead>
                        <tr>
                                <th><?php esc_html_e( 'Dosya', 'bilgiport' ); ?></th>
                                <th><?php esc_html_e( 'Amaç', 'bilgiport' ); ?></th>
                                <th><?php esc_html_e( 'Kullanım', 'bilgiport' ); ?></th>
                                <th><?php esc_html_e( 'Durum', 'bilgiport' ); ?></th>
                        </tr>
                </thead>
                <tbody>
                        <?php foreach ( bilgiport_uma_templates() as $tpl ) : ?>
                                <tr>
                                        <td><code><?php echo esc_html( $tpl['file'] ); ?></code></td>
                                        <td><?php echo esc_html( $tpl['title'] ); ?></td>
                                        <td><?php echo esc_html( $tpl['used'] ); ?></td>
                                        <td><span class="bp-uma-badge bp-uma-badge--<?php echo esc_attr( $tpl['badgeType'] ); ?>"><?php echo esc_html( $tpl['badge'] ); ?></span></td>
                                </tr>
                        <?php endforeach; ?>
                </tbody>
        </table>
        <?php
        bilgiport_uma_footer();
}

/**
 * Editör sayfası.
 */
function bilgiport_uma_page_editor(): void {
        $options = wp_parse_args(
                (array) get_option( 'bilgiport_editor_options', array() ),
                array(
                        'font'     => 'Noto Sans',
                        'size'     => '12pt',
                        'autosave' => 20,
                )
        );

        $fonts = array(
                'Noto Sans'      => 'Noto Sans (varsayılan)',
                'Inter'          => 'Inter',
                'Aleo'           => 'Aleo',
                'Open Sans'      => 'Open Sans',
                'Georgia'        => 'Georgia',
                'Times New Roman' => 'Times New Roman',
                'Arial'          => 'Arial',
                'Verdana'        => 'Verdana',
                'Trebuchet MS'   => 'Trebuchet MS',
                'Courier New'    => 'Courier New',
                'system-ui'      => 'Sistem',
        );

        bilgiport_uma_header(
                __( 'Editör', 'bilgiport' ),
                'edit-page',
                __( 'Yazım editörünün varsayılan yazı tipi, boyutu ve yerel taslak aralığı.', 'bilgiport' )
        );
        ?>
        <form method="post" action="options.php">
                <?php settings_fields( 'bilgiport_uma_editor' ); ?>
                <table class="form-table bp-uma-table" role="presentation">
                        <tr>
                                <th scope="row"><label for="bp_uma_font"><?php esc_html_e( 'Varsayılan yazı tipi', 'bilgiport' ); ?></label></th>
                                <td>
                                        <select id="bp_uma_font" name="bilgiport_editor_options[font]">
                                                <?php foreach ( $fonts as $value => $label ) : ?>
                                                        <option value="<?php echo esc_attr( $value ); ?>" <?php selected( $options['font'], $value ); ?>><?php echo esc_html( $label ); ?></option>
                                                <?php endforeach; ?>
                                        </select>
                                </td>
                        </tr>
                        <tr>
                                <th scope="row"><label for="bp_uma_size"><?php esc_html_e( 'Varsayılan boyut', 'bilgiport' ); ?></label></th>
                                <td>
                                        <select id="bp_uma_size" name="bilgiport_editor_options[size]">
                                                <?php foreach ( array( '10pt', '11pt', '12pt', '14pt', '16pt', '18pt', '24pt', '32pt', '48pt' ) as $size ) : ?>
                                                        <option value="<?php echo esc_attr( $size ); ?>" <?php selected( $options['size'], $size ); ?>><?php echo esc_html( $size ); ?></option>
                                                <?php endforeach; ?>
                                        </select>
                                </td>
                        </tr>
                        <tr>
                                <th scope="row"><label for="bp_uma_autosave"><?php esc_html_e( 'Yerel taslak aralığı (saniye)', 'bilgiport' ); ?></label></th>
                                <td>
                                        <input type="number" id="bp_uma_autosave" name="bilgiport_editor_options[autosave]" value="<?php echo esc_attr( (string) (int) $options['autosave'] ); ?>" min="5" max="120" step="5" class="small-text" />
                                        <p class="description"><?php esc_html_e( '5–120 saniye (varsayılan 20). Taslaklar tarayıcıda saklanır.', 'bilgiport' ); ?></p>
                                </td>
                        </tr>
                </table>
                <?php submit_button(); ?>
        </form>
        <?php
        bilgiport_uma_footer();
}

/**
 * Araçlar sayfası.
 */
function bilgiport_uma_page_tools(): void {
        $flushed = false;

        if ( isset( $_POST['bilgiport_flush'] ) && check_admin_referer( 'bilgiport_flush' ) ) {
                flush_rewrite_rules();
                $flushed = true;
        }

        bilgiport_uma_header(
                __( 'Araçlar', 'bilgiport' ),
                'admin-tools',
                __( 'Kalıcı bağlantı yeniden yazma, hızlı bağlantılar ve demo içerik.', 'bilgiport' )
        );

        if ( $flushed ) {
                echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Kalıcı bağlantılar yeniden yazıldı.', 'bilgiport' ) . '</p></div>';
        }
        ?>
        <table class="form-table bp-uma-table" role="presentation">
                <tr>
                        <th scope="row"><?php esc_html_e( 'Kalıcı bağlantılar', 'bilgiport' ); ?></th>
                        <td>
                                <form method="post">
                                        <?php wp_nonce_field( 'bilgiport_flush' ); ?>
                                        <button type="submit" name="bilgiport_flush" value="1" class="button button-primary"><?php esc_html_e( 'Yeniden yaz (flush)', 'bilgiport' ); ?></button>
                                </form>
                                <p class="description"><?php esc_html_e( '404 hatalarında ya da içerik tipi adresleri değiştiğinde kullanın.', 'bilgiport' ); ?></p>
                        </td>
                </tr>
                <tr>
                        <th scope="row"><?php esc_html_e( 'Hızlı bağlantılar', 'bilgiport' ); ?></th>
                        <td>
                                <a class="button" href="<?php echo esc_url( home_url( '/?s=' ) ); ?>"><?php esc_html_e( 'Arama sayfası', 'bilgiport' ); ?></a>
                                <a class="button" href="<?php echo esc_url( get_post_type_archive_link( 'bilgiport_video' ) ?: home_url( '/' ) ); ?>"><?php esc_html_e( 'Video portalı', 'bilgiport' ); ?></a>
                                <a class="button" href="<?php echo esc_url( get_post_type_archive_link( 'bilgiport_photo' ) ?: home_url( '/' ) ); ?>"><?php esc_html_e( 'Fotoğraf portalı', 'bilgiport' ); ?></a>
                                <a class="button" href="<?php echo esc_url( get_post_type_archive_link( 'bilgiport_status' ) ?: home_url( '/' ) ); ?>"><?php esc_html_e( 'Sosyal portal', 'bilgiport' ); ?></a>
                        </td>
                </tr>
                <tr>
                        <th scope="row"><?php esc_html_e( 'Demo içerik', 'bilgiport' ); ?></th>
                        <td>
                                <p class="description"><?php esc_html_e( 'bilgiport-demo-icerik.xml dosyasını Araçlar > İçe Aktar > WordPress üzerinden içe aktarabilirsiniz.', 'bilgiport' ); ?></p>
                                <?php if ( class_exists( 'WP_Importer' ) ) : ?>
                                        <a class="button" href="<?php echo esc_url( admin_url( 'admin.php?import=wordpress' ) ); ?>"><?php esc_html_e( 'İçe aktarıcüyü aç', 'bilgiport' ); ?></a>
                                <?php else : ?>
                                        <span class="bp-uma-badge bp-uma-badge--warn"><?php esc_html_e( 'WordPress içe aktarıcı eklentisi etkin değil', 'bilgiport' ); ?></span>
                                <?php endif; ?>
                        </td>
                </tr>
        </table>
        <?php
        bilgiport_uma_footer();
}

/**
 * Eklenti sayfası.
 */
function bilgiport_uma_page_plugins(): void {
        if ( ! function_exists( 'get_plugins' ) ) {
                require_once ABSPATH . 'wp-admin/includes/plugin.php';
        }

        $active = (array) get_option( 'active_plugins', array() );
        $count  = count( $active );

        bilgiport_uma_header(
                __( 'Eklenti', 'bilgiport' ),
                'admin-plugins',
                __( 'Tema bağımsız çalışır; zorunlu eklenti yok. Etkin eklentiler ve öneriler aşağıda.', 'bilgiport' )
        );
        ?>
        <div class="bp-uma-grid">
                <div class="bp-uma-card">
                        <h3><span class="dashicons dashicons-editor-code"></span> <?php esc_html_e( 'Etkin eklenti sayısı', 'bilgiport' ); ?></h3>
                        <p><?php echo esc_html( number_format_i18n( $count ) ); ?></p>
                </div>
                <div class="bp-uma-card">
                        <h3><span class="dashicons dashicons-database"></span> SQLite (isteğe bağlı)</h3>
                        <p>
                                <?php
                                $sqlite = class_exists( 'WP_SQLite_DB' ) || class_exists( 'WP_SQLite\DB' ) || class_exists( 'SQLite3' );
                                echo esc_html( $sqlite ? __( 'SQLite desteği sunucuda kullanılabilir.', 'bilgiport' ) : __( 'SQLite desteği bulunamadı.', 'bilgiport' ) );
                                ?>
                        </p>
                </div>
                <div class="bp-uma-card">
                        <h3><span class="dashicons dashicons-universal-access-alt"></span> <?php esc_html_e( 'Öneri', 'bilgiport' ); ?></h3>
                        <p><?php esc_html_e( 'Tema tüm modülleriyle kendi içinde çalışır; ek eklenti gerekmez.', 'bilgiport' ); ?></p>
                </div>
        </div>

        <?php if ( ! empty( $active ) ) : ?>
                <h2><?php esc_html_e( 'Etkin eklentiler', 'bilgiport' ); ?></h2>
                <table class="widefat striped bp-uma-table">
                        <thead>
                                <tr><th><?php esc_html_e( 'Eklenti', 'bilgiport' ); ?></th><th><?php esc_html_e( 'Sürüm', 'bilgiport' ); ?></th></tr>
                        </thead>
                        <tbody>
                                <?php
                                foreach ( $active as $plugin_file ) {
                                        $data = get_plugin_data( WP_PLUGIN_DIR . '/' . $plugin_file, false, true );
                                        printf(
                                                '<tr><td>%1$s</td><td>%2$s</td></tr>',
                                                esc_html( $data['Name'] ?: $plugin_file ),
                                                esc_html( (string) $data['Version'] )
                                        );
                                }
                                ?>
                        </tbody>
                </table>
        <?php endif; ?>

        <p class="bp-uma-note">
                <a class="button" href="<?php echo esc_url( admin_url( 'plugins.php' ) ); ?>"><?php esc_html_e( 'Eklenti yönetimine git', 'bilgiport' ); ?></a>
        </p>
        <?php
        bilgiport_uma_footer();
}

/**
 * Tema Tercüme sayfası.
 */
function bilgiport_uma_page_translation(): void {
        $locale = determine_locale();
        $pot    = BILGIPORT_DIR . '/languages/bilgiport.pot';
        $mo     = BILGIPORT_DIR . '/languages/bilgiport-' . $locale . '.mo';
        $mo_en  = BILGIPORT_DIR . '/languages/bilgiport-en_US.mo';

        $strings = 0;
        if ( file_exists( $pot ) ) {
                $strings = (int) preg_match_all( '/^msgid "(?!\s*")/m', (string) file_get_contents( $pot ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
        }

        $loaded  = is_textdomain_loaded( 'bilgiport' );
        $mo_file = file_exists( $mo ) ? $mo : ( file_exists( $mo_en ) ? $mo_en : '' );

        bilgiport_uma_header(
                __( 'Tema Tercüme', 'bilgiport' ),
                'translation',
                __( 'Tema dizgeleri Türkçe yazılmıştır; İngilizce çeviri paketiyle gelir. Diğer diller için .po/.mo üretebilirsiniz.', 'bilgiport' )
        );
        ?>
        <table class="form-table bp-uma-table" role="presentation">
                <tr>
                        <th><?php esc_html_e( 'Site dili', 'bilgiport' ); ?></th>
                        <td><code><?php echo esc_html( $locale ); ?></code></td>
                </tr>
                <tr>
                        <th><?php esc_html_e( 'Çeviri yük durumu', 'bilgiport' ); ?></th>
                        <td>
                                <span class="bp-uma-badge bp-uma-badge--<?php echo esc_attr( $loaded ? 'ok' : 'warn' ); ?>">
                                        <?php echo esc_html( $loaded ? __( 'Yüklendi', 'bilgiport' ) : __( 'Yüklenemedi', 'bilgiport' ) ); ?>
                                </span>
                        </td>
                </tr>
                <tr>
                        <th><?php esc_html_e( 'Çeviri dosyası', 'bilgiport' ); ?></th>
                        <td>
                                <?php
                                if ( '' !== $mo_file ) {
                                        echo '<code>' . esc_html( wp_basename( $mo_file ) ) . '</code>';
                                } else {
                                        echo '<span class="bp-uma-badge bp-uma-badge--warn">' . esc_html__( 'Bu dil için .mo yok', 'bilgiport' ) . '</span>';
                                }
                                ?>
                        </td>
                </tr>
                <tr>
                        <th><?php esc_html_e( 'Dizge sayısı', 'bilgiport' ); ?></th>
                        <td><?php echo esc_html( number_format_i18n( $strings ) ); ?></td>
                </tr>
                <tr>
                        <th><?php esc_html_e( 'Nasıl çevrilir?', 'bilgiport' ); ?></th>
                        <td>
                                <p class="bp-uma-note"><?php esc_html_e( '1) languages/bilgiport.pot dosyasını Poedit ile açın. 2) Hedef dili seçip çevirin ve bilgiport-{dil_kodu}.mo olarak kaydedin. 3) Alternatif olarak Loco Translate eklentisini kullanın.', 'bilgiport' ); ?></p>
                        </td>
                </tr>
        </table>

        <h2><?php esc_html_e( 'Paket içi çeviri dosyaları', 'bilgiport' ); ?></h2>
        <table class="widefat striped bp-uma-table">
                <thead><tr><th><?php esc_html_e( 'Dosya', 'bilgiport' ); ?></th><th><?php esc_html_e( 'Boyut', 'bilgiport' ); ?></th></tr></thead>
                <tbody>
                        <?php
                        foreach ( glob( BILGIPORT_DIR . '/languages/*' ) ?: array() as $lang_file ) {
                                printf(
                                        '<tr><td><code>%1$s</code></td><td>%2$s</td></tr>',
                                        esc_html( wp_basename( $lang_file ) ),
                                        esc_html( size_format( (int) filesize( $lang_file ) ) )
                                );
                        }
                        ?>
                </tbody>
        </table>
        <?php
        bilgiport_uma_footer();
}

/**
 * Sistem Raporu sayfası.
 */
function bilgiport_uma_page_system(): void {
        global $wpdb;

        $wp_version = get_bloginfo( 'version' );
        $php_ver    = PHP_VERSION;
        $memory     = defined( 'WP_MEMORY_LIMIT' ) ? WP_MEMORY_LIMIT : '?';
        $memory_max = defined( 'WP_MAX_MEMORY_LIMIT' ) ? WP_MAX_MEMORY_LIMIT : $memory;
        $ssl        = is_ssl();
        $upload_max = wp_max_upload_size();
        $zip        = class_exists( 'ZipArchive' );

        $webp = false;
        if ( function_exists( 'imagewebp' ) ) {
                $webp = true;
        } elseif ( extension_loaded( 'imagick' ) && class_exists( 'Imagick' ) && method_exists( 'Imagick', 'queryFormats' ) ) {
                $webp = (array) Imagick::queryFormats( 'WEBP' ) !== array();
        }

        $sqlite = class_exists( 'WP_SQLite_DB' ) || class_exists( 'WP_SQLite\DB' );
        $db_ver = '';
        try {
                $db_ver = (string) $wpdb->db_version();
        } catch ( \Throwable $e ) { // phpcs:ignore
                $db_ver = '';
        }

        $theme_version = wp_get_theme()->get( 'Version' );

        $modules = array(
                'setup.php'        => defined( 'BILGIPORT_VERSION' ),
                'post-types.php'   => post_type_exists( 'bilgiport_video' ),
                'template-tags.php' => function_exists( 'bilgiport_entry_meta' ),
                'customizer.php'   => function_exists( 'bilgiport_customizer_css' ),
                'rest-api.php'     => function_exists( 'bilgiport_rest_compose' ),
                'random-article.php' => function_exists( 'bilgiport_random_redirect' ),
                'profile.php'      => function_exists( 'bilgiport_pre_get_avatar' ),
                'uma-panel.php'    => function_exists( 'bilgiport_uma_menu' ),
        );

        $active_plugins = count( (array) get_option( 'active_plugins', array() ) );

        bilgiport_uma_header(
                __( 'Sistem Raporu', 'bilgiport' ),
                'dashboard',
                __( 'Sunucu ve tema ortamının anlık durumu.', 'bilgiport' )
        );

        $row = static function ( string $label, string $value, bool $ok ): void {
                printf(
                        '<tr><th>%1$s</th><td><span class="bp-uma-dot bp-uma-dot--%3$s"></span>%2$s</td></tr>',
                        esc_html( $label ),
                        esc_html( $value ),
                        $ok ? 'ok' : 'warn'
                );
        };
        ?>
        <table class="widefat striped bp-uma-table">
                <tbody>
                        <?php
                        $row( __( 'WordPress sürümü', 'bilgiport' ), $wp_version, version_compare( $wp_version, '7.0', '>=' ) );
                        $row( __( 'PHP sürümü', 'bilgiport' ), $php_ver, version_compare( $php_ver, '8.0', '>=' ) );
                        $row(
                                __( 'WP bellek sınırı', 'bilgiport' ),
                                sprintf( '%s (maks. %s)', size_format( wp_convert_hr_to_bytes( $memory ) ), size_format( wp_convert_hr_to_bytes( $memory_max ) ) ),
                                wp_convert_hr_to_bytes( $memory ) >= 64 * MB_IN_BYTES
                        );
                        $row( __( 'SSL durumu', 'bilgiport' ), $ssl ? __( 'Etkin (https)', 'bilgiport' ) : __( 'Etkin değil (http)', 'bilgiport' ), $ssl );
                        $row( __( 'Maks. yükleme boyutu', 'bilgiport' ), size_format( $upload_max ), $upload_max >= 2 * MB_IN_BYTES );
                        $row( __( 'ZipArchive durumu', 'bilgiport' ), $zip ? __( 'Kullanılabilir', 'bilgiport' ) : __( 'Yok', 'bilgiport' ), $zip );
                        $row( __( 'WebP üretimi durumu', 'bilgiport' ), $webp ? __( 'Destekleniyor (GD/Imagick)', 'bilgiport' ) : __( 'Desteklenmiyor', 'bilgiport' ), $webp );
                        $row(
                                __( 'Veri tabanı', 'bilgiport' ),
                                ( $sqlite ? __( 'SQLite', 'bilgiport' ) : __( 'MySQL/MariaDB', 'bilgiport' ) ) . ( '' !== $db_ver ? ' · ' . $db_ver : '' ),
                                true
                        );
                        $row( __( 'Tema sürümü', 'bilgiport' ), $theme_version, version_compare( $theme_version, '1.1.0', '>=' ) );
                        $row( __( 'Etkin eklenti sayısı', 'bilgiport' ), number_format_i18n( $active_plugins ), true );
                        ?>
                </tbody>
        </table>

        <h2><?php esc_html_e( 'Tema modülleri', 'bilgiport' ); ?></h2>
        <table class="widefat striped bp-uma-table">
                <thead><tr><th><?php esc_html_e( 'Modül', 'bilgiport' ); ?></th><th><?php esc_html_e( 'Durum', 'bilgiport' ); ?></th></tr></thead>
                <tbody>
                        <?php
                        foreach ( $modules as $module => $ok ) {
                                printf(
                                        '<tr><td><code>inc/%1$s</code></td><td><span class="bp-uma-badge bp-uma-badge--%2$s">%3$s</span></td></tr>',
                                        esc_html( $module ),
                                        esc_attr( $ok ? 'ok' : 'warn' ),
                                        esc_html( $ok ? __( 'Yüklendi', 'bilgiport' ) : __( 'Yüklenemedi', 'bilgiport' ) )
                                );
                        }
                        ?>
                </tbody>
        </table>
        <?php
        bilgiport_uma_footer();
}
