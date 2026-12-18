<?php
/**
 * Şablon yardımcı fonksiyonları: ikonlar, portallar, kartlar, breadcrumb,
 * hashtag bağlama, arama vurgulama, video gömme.
 *
 * @package BilgiPort
 */

if ( ! defined( 'ABSPATH' ) ) {
        exit;
}

/**
 * Satır içi SVG ikon döndürür (yazar tarafından kontrol edilen güvenli içerik).
 *
 * @param string $name İkon adı.
 * @param int    $size Boyut (px).
 * @return string SVG biçimlendirmesi.
 */
function bilgiport_icon( string $name, int $size = 20 ): string {
        $icons = array(
                'search'      => '<circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>',
                'menu'        => '<line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/>',
                'close'       => '<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>',
                'edit'        => '<path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/>',
                'verified'    => '<path d="M12 2l2.4 2.4 3.3-.4 1 3.2 3 1.5-1.3 3.1 1.3 3.1-3 1.5-1 3.2-3.3-.4L12 22l-2.4-2.4-3.3.4-1-3.2-3-1.5 1.3-3.1L2.3 9.1l3-1.5 1-3.2 3.3.4z"/><polyline points="9 12 11.2 14.2 15.4 10"/>',
                'plus'        => '<line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>',
                'trash'       => '<polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>',
                'arrow-left'  => '<line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>',
                'compass'     => '<circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/>',
                'home'        => '<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>',
                'video'       => '<polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2" ry="2"/>',
                'camera'      => '<path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/>',
                'users'       => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
                'refresh'     => '<polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/>',
                'tag'         => '<path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/>',
                'hash'        => '<line x1="4" y1="9" x2="20" y2="9"/><line x1="4" y1="15" x2="20" y2="15"/><line x1="10" y1="3" x2="8" y2="21"/><line x1="16" y1="3" x2="14" y2="21"/>',
                'clock'       => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
                'eye'         => '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>',
                'link'        => '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>',
                'download'    => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>',
                'check'       => '<polyline points="20 6 9 17 4 12"/>',
                'arrow-right' => '<line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>',
                'heart'       => '<path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>',
                'repeat'      => '<polyline points="17 1 21 5 17 9"/><path d="M3 11V9a4 4 0 0 1 4-4h14"/><polyline points="7 23 3 19 7 15"/><path d="M21 13v2a4 4 0 0 1-4 4H3"/>',
                'message'     => '<path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>',
                'file'        => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/>',
                'image'       => '<rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/>',
                'calendar'    => '<rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>',
                'user'        => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
                'external'    => '<path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/>',
                'info'        => '<circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/>',
                'zap'         => '<polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>',
        );

        if ( ! isset( $icons[ $name ] ) ) {
                return '';
        }

        return sprintf(
                '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="%1$d" height="%1$d" aria-hidden="true" focusable="false">%2$s</svg>',
                $size,
                $icons[ $name ]
        );
}

/**
 * wp_nav_menu yedeği: portal çipleri (ana menü).
 *
 * @param array $args wp_nav_menu argümanları (kullanılmaz).
 */
function bilgiport_nav_fallback( array $args = array() ): void {
        unset( $args );
        bilgiport_portal_chips( true );
}

/**
 * Portal bölümünün kalıcı bağlantısını döndürür.
 *
 * @param string $key enc|search|video|gallery|social|editor.
 * @return string URL.
 */
function bilgiport_portal_url( string $key ): string {
        switch ( $key ) {
                case 'enc':
                        return home_url( '/' );
                case 'search':
                        return home_url( '?s=' );
                case 'video':
                        $url = get_post_type_archive_link( 'bilgiport_video' );
                        return $url ?: ( get_permalink( bilgiport_page_id_by_template( 'page-templates/tpl-videos.php' ) ) ?: home_url( '/' ) );
                case 'gallery':
                        $url = get_post_type_archive_link( 'bilgiport_photo' );
                        return $url ?: ( get_permalink( bilgiport_page_id_by_template( 'page-templates/tpl-gallery.php' ) ) ?: home_url( '/' ) );
                case 'social':
                        $url = get_post_type_archive_link( 'bilgiport_status' );
                        return $url ?: ( get_permalink( bilgiport_page_id_by_template( 'page-templates/tpl-social.php' ) ) ?: home_url( '/' ) );
                case 'editor':
                        return bilgiport_editor_url();
        }
        return home_url( '/' );
}

/**
 * Yazım editörü sayfasının adresi.
 *
 * @return string URL.
 */
function bilgiport_editor_url(): string {
        $page_id = bilgiport_page_id_by_template( 'page-templates/tpl-editor.php' );

        if ( $page_id ) {
                return get_permalink( $page_id );
        }

        return home_url( '/' );
}

/**
 * Portal çipleri (gezinti listesi) döndürür/çağırır.
 *
 * @param bool $echo Çıktıyı bastırmak için true.
 * @param bool $list Ul/li biçiminde listelemek için true (footer).
 * @return string|null Biçimlendirme (echo false ise).
 */
function bilgiport_portal_chips( bool $echo = true, bool $list = false ): ?string {
        $sections = array(
                'enc'     => array( __( 'Ansiklopedi', 'bilgiport' ), 'compass', __( 'Maddeler', 'bilgiport' ) ),
                'search'  => array( __( 'Ara', 'bilgiport' ), 'search', __( 'Gizlilik odaklı arama', 'bilgiport' ) ),
                'video'   => array( __( 'Video', 'bilgiport' ), 'video', __( 'İzle', 'bilgiport' ) ),
                'gallery' => array( __( 'Fotoğraflar', 'bilgiport' ), 'camera', __( 'Serbest görseller', 'bilgiport' ) ),
                'social'  => array( __( 'Sosyal', 'bilgiport' ), 'users', __( 'Sade kart akışı', 'bilgiport' ) ),
                'editor'  => array( __( 'Editör', 'bilgiport' ), 'edit', __( 'Madde yaz', 'bilgiport' ) ),
        );

        $html = $list ? '<ul class="bp-footer__links">' : '<div class="bp-portal-chips">';

        foreach ( $sections as $key => $data ) {
                $url   = bilgiport_portal_url( $key );
                $dot   = 'enc' === $key ? 'compass' : $key;
                $icon  = 'enc' === $key ? 'compass' : $key;

                if ( $list ) {
                        $html .= sprintf(
                                '<li><a href="%1$s">%2$s</a></li>',
                                esc_url( $url ),
                                esc_html( $data[0] )
                        );
                } else {
                        $html .= sprintf(
                                '<a class="bp-chip" href="%1$s"><span class="bp-dot bp-dot--%2$s" aria-hidden="true"></span>%3$s <span class="bp-chip__hint">%4$s</span></a>',
                                esc_url( $url ),
                                esc_attr( $dot ),
                                esc_html( $data[0] ),
                                esc_html( $data[2] )
                        );
                }
        }

        $html .= $list ? '</ul>' : '</div>';

        if ( $echo ) {
                echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- içerik yukarıda kaçışlanmıştır.
                return null;
        }

        return $html;
}

/**
 * Bağlam duyarlı breadcrumb döndürür.
 *
 * @return string Biçimlendirme.
 */
function bilgiport_breadcrumb(): string {
        $items = array(
                array(
                        'label' => __( 'Ana Sayfa', 'bilgiport' ),
                        'url'   => home_url( '/' ),
                ),
        );

        if ( is_front_page() ) {
                return '';
        }

        $section_labels = array(
                'enc'     => __( 'Ansiklopedi', 'bilgiport' ),
                'search'  => __( 'Arama', 'bilgiport' ),
                'video'   => __( 'Video', 'bilgiport' ),
                'gallery' => __( 'Fotoğraflar', 'bilgiport' ),
                'social'  => __( 'Sosyal', 'bilgiport' ),
                'editor'  => __( 'Editör', 'bilgiport' ),
        );

        $section = bilgiport_section();
        $items[] = array(
                'label' => $section_labels[ $section ] ?? __( 'Sayfa', 'bilgiport' ),
                'url'   => bilgiport_portal_url( $section ),
        );

        if ( is_singular() ) {
                $tax_map = array(
                        'bilgiport_video'  => 'bilgiport_video_cat',
                        'bilgiport_photo'  => 'bilgiport_photo_cat',
                        'bilgiport_status' => 'bilgiport_status_tag',
                        'post'             => 'category',
                );

                $post_type = get_post_type();
                if ( isset( $tax_map[ $post_type ] ) ) {
                        $terms = get_the_terms( get_the_ID(), $tax_map[ $post_type ] );
                        if ( $terms && ! is_wp_error( $terms ) ) {
                                $items[] = array(
                                        'label' => $terms[0]->name,
                                        'url'   => get_term_link( $terms[0] ),
                                );
                        }
                }

                $items[] = array(
                        'label' => get_the_title(),
                        'url'   => '',
                );
        } elseif ( is_tax() || is_category() || is_tag() ) {
                $queried = get_queried_object();
                if ( $queried instanceof WP_Term ) {
                        $items[] = array(
                                'label' => $queried->name,
                                'url'   => '',
                        );
                }
        } elseif ( is_search() ) {
                $items[] = array(
                        'label' => sprintf( '&ldquo;%s&rdquo;', esc_html( get_search_query() ) ),
                        'url'   => '',
                );
        } elseif ( is_archive() ) {
                $items[] = array(
                        'label' => wp_strip_all_tags( get_the_archive_title() ),
                        'url'   => '',
                );
        } elseif ( is_page() ) {
                $items[] = array(
                        'label' => get_the_title(),
                        'url'   => '',
                );
        }

        $html = '<nav class="bp-breadcrumb" aria-label="' . esc_attr__( 'Sayfa yolu', 'bilgiport' ) . '"><ol>';
        $last = count( $items ) - 1;

        foreach ( $items as $i => $item ) {
                if ( $i < $last && '' !== $item['url'] ) {
                        $html .= sprintf( '<li><a href="%1$s">%2$s</a></li>', esc_url( $item['url'] ), wp_kses_post( $item['label'] ) );
                } else {
                        $html .= sprintf( '<li aria-current="page">%s</li>', wp_kses_post( $item['label'] ) );
                }
        }

        $html .= '</ol></nav>';

        return $html;
}

/**
 * Gönderinin içeriği türünü ve etiketini döndürür.
 *
 * @param WP_Post $post Gönderi.
 * @return array{key:string,label:string} Tür anahtarı ve etiketi.
 */
function bilgiport_post_kind( WP_Post $post ): array {
        $map = array(
                'post'             => array( 'post', __( 'Madde', 'bilgiport' ) ),
                'page'             => array( 'page', __( 'Sayfa', 'bilgiport' ) ),
                'bilgiport_video'  => array( 'video', __( 'Video', 'bilgiport' ) ),
                'bilgiport_photo'  => array( 'photo', __( 'Fotoğraf', 'bilgiport' ) ),
                'bilgiport_status' => array( 'status', __( 'Gönderi', 'bilgiport' ) ),
        );

        $kind = $map[ $post->post_type ] ?? array( 'post', __( 'İçerik', 'bilgiport' ) );

        return array(
                'key'   => $kind[0],
                'label' => $kind[1],
        );
}

/**
 * Okuma süresi (dakika).
 *
 * @param WP_Post $post Gönderi.
 * @return int Dakika.
 */
function bilgiport_reading_time( WP_Post $post ): int {
        $words = str_word_count( wp_strip_all_tags( $post->post_content ) );
        return max( 1, (int) ceil( $words / 200 ) );
}

/**
 * Kısa zaman etiketi: 7 günden yeniyse "x önce", değilse tarih.
 *
 * @param WP_Post $post Gönderi.
 * @return string Etiket.
 */
function bilgiport_time_short( WP_Post $post ): string {
        $diff = time() - (int) get_post_time( 'U', true, $post );

        if ( $diff < WEEK_IN_SECONDS ) {
                return sprintf(
                        /* translators: %s: İnsan okunur süre. */
                        __( '%s önce', 'bilgiport' ),
                        human_time_diff( (int) get_post_time( 'U', true, $post ) )
                );
        }

        return date_i18n( 'j F Y', (int) get_post_time( 'U', true, $post ) );
}

/**
 * Yazar rozeti (hover kartı) döndürür. Yazar adı görünür; yazar arşiv
 * bağlantısı hiçbir yerde gösterilmez. Adın üzerine gelindiğinde açılır
 * kutuda avatar, onay rozeti, yazar bilgisi ve web bağlantısı görünür.
 *
 * @param int $user_id Yazar ID.
 * @return string Biçimlendirme.
 */
function bilgiport_author_chip( int $user_id ): string {
        $user = get_userdata( $user_id );

        if ( ! $user ) {
                return sprintf(
                        '<span class="bp-author bp-author--guest"><span class="bp-author__name">%s</span></span>',
                        esc_html__( 'Misafir', 'bilgiport' )
                );
        }

        $verified = (bool) get_user_meta( $user_id, 'bilgiport_verified', true );
        $bio      = wp_strip_all_tags( (string) get_user_meta( $user_id, 'description', true ) );
        $website  = $user->user_url;
        $role_key = $user->roles[0] ?? '';

        $role_labels = array(
                'administrator' => __( 'Yönetici', 'bilgiport' ),
                'editor'        => __( 'Editör', 'bilgiport' ),
                'author'        => __( 'Yazar', 'bilgiport' ),
                'contributor'   => __( 'Katkıda bulunan', 'bilgiport' ),
        );

        $card  = '<span class="bp-author__card" role="tooltip">';
        $card .= '<span class="bp-author__cardhead">';
        $card .= '<span class="bp-author__avatar">' . get_avatar( $user_id, 64 ) . '</span>';
        $card .= '<span class="bp-author__idbox">';
        $card .= '<span class="bp-author__idname">' . esc_html( $user->display_name );
        if ( $verified ) {
                $card .= ' <span class="bp-author__badge" title="' . esc_attr__( 'Onaylı yazar', 'bilgiport' ) . '">' . bilgiport_icon( 'verified', 14 ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        }
        $card .= '</span>';
        $card .= '<span class="bp-author__idhandle">@' . esc_html( $user->user_nicename ) . '</span>';
        if ( '' !== $role_key ) {
                $card .= '<span class="bp-author__role">' . esc_html( $role_labels[ $role_key ] ?? ucwords( $role_key ) ) . '</span>';
        }
        $card .= '</span></span>';

        if ( '' !== $bio ) {
                $card .= '<span class="bp-author__bio">' . esc_html( wp_trim_words( $bio, 28, '…' ) ) . '</span>';
        }

        $links = bilgiport_get_social_links( $user_id );

        if ( '' !== $website || ! empty( $links ) ) {
                $card .= '<span class="bp-author__links">';

                if ( '' !== $website ) {
                        $card .= sprintf(
                                '<a class="bp-author__web" href="%1$s" target="_blank" rel="noopener nofollow">%2$s %3$s</a>',
                                esc_url( $website ),
                                bilgiport_icon( 'external', 13 ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                                esc_html( wp_parse_url( $website, PHP_URL_HOST ) ?: $website )
                        );
                }

                foreach ( $links as $link ) {
                        $card .= sprintf(
                                '<a class="bp-author__web" href="%1$s" target="_blank" rel="noopener nofollow">%2$s %3$s</a>',
                                esc_url( $link['url'] ),
                                bilgiport_icon( 'link', 13 ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                                esc_html( $link['label'] )
                        );
                }

                $card .= '</span>';
        }

        $card .= '</span>';

        return sprintf(
                '<span class="bp-author" tabindex="0" role="button" aria-label="%1$s: %2$s" data-bp-author>%3$s%4$s</span>',
                esc_attr__( 'Yazar', 'bilgiport' ),
                esc_attr( $user->display_name ),
                '<span class="bp-author__name">' . esc_html( $user->display_name ) . '</span>',
                $card
        );
}

/**
 * Gönderi üst meta bilgisi (yazar, tarih, okuma süresi). Yazar adı görünür
 * ancak yazar arşiv bağlantısı gösterilmez; hover kartı ile yazar bilgisi
 * sunulur.
 *
 * @param WP_Post|null $post Gönderi (null: döngüdeki).
 * @return string Biçimlendirme.
 */
function bilgiport_entry_meta( ?WP_Post $post = null ): string {
        $post      = $post ?: get_post();
        $icon_size = 14;
        $author    = bilgiport_features()['author_card'] ? bilgiport_author_chip( (int) $post->post_author ) : sprintf(
                '<span class="bp-author bp-author--plain"><span class="bp-author__name">%s</span></span>',
                esc_html( get_the_author_meta( 'display_name', $post->post_author ) )
        );

        $html = '<div class="bp-meta">';
        $html .= sprintf(
                '<span class="bp-meta__author">%1$s %2$s</span>',
                bilgiport_icon( 'user', $icon_size ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                $author // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- yukarıda kaçışlanmıştır.
        );
        $html .= sprintf(
                '<span class="bp-meta__date">%1$s <time datetime="%2$s">%3$s</time></span>',
                bilgiport_icon( 'calendar', $icon_size ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                esc_attr( get_the_date( 'c', $post ) ),
                esc_html( get_the_date( '', $post ) )
        );
        $html .= sprintf(
                '<span class="bp-meta__read">%1$s %2$s %3$s</span>',
                bilgiport_icon( 'clock', $icon_size ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                esc_html( (string) bilgiport_reading_time( $post ) ),
                esc_html__( 'dk okuma', 'bilgiport' )
        );
        $html .= '</div>';

        return $html;
}

/**
 * Rastgele madde adresi.
 *
 * @return string URL.
 */
function bilgiport_random_url(): string {
        return home_url( '/?bilgiport_random=1' );
}

/**
 * Portal istatistikleri.
 *
 * @return array{posts:int,videos:int,photos:int,statuses:int,users:int}
 */
function bilgiport_stats(): array {
        return array(
                'posts'    => (int) wp_count_posts( 'post' )->publish,
                'videos'   => (int) wp_count_posts( 'bilgiport_video' )->publish,
                'photos'   => (int) wp_count_posts( 'bilgiport_photo' )->publish,
                'statuses' => (int) wp_count_posts( 'bilgiport_status' )->publish,
                'users'    => count_users()['total_users'],
        );
}

/**
 * "Günün maddesi" için öne çıkan gönderi: sabitlenmiş yoksa en yeni.
 *
 * @return WP_Post|null
 */
function bilgiport_get_featured_post(): ?WP_Post {
        $sticky = get_option( 'sticky_posts' );

        if ( ! empty( $sticky ) ) {
                $query = new WP_Query(
                        array(
                                'post_type'      => 'post',
                                'post_status'    => 'publish',
                                'post__in'       => $sticky,
                                'posts_per_page' => 1,
                                'no_found_rows'  => true,
                        )
                );
                if ( $query->have_posts() ) {
                        return $query->posts[0];
                }
        }

        $query = new WP_Query(
                array(
                        'post_type'           => 'post',
                        'post_status'         => 'publish',
                        'posts_per_page'      => 1,
                        'no_found_rows'       => true,
                        'ignore_sticky_posts' => true,
                )
        );

        return $query->have_posts() ? $query->posts[0] : null;
}

/**
 * Madde satırı (liste öğesi) döndürür.
 *
 * @param WP_Post $post        Gönderi.
 * @param bool    $with_excerpt Özet gösterilsin mi.
 * @return string Biçimlendirme.
 */
function bilgiport_render_article_row( WP_Post $post, bool $with_excerpt = true ): string {
        ob_start();
        ?>
        <article class="bp-row">
                <h3 class="bp-row__title"><a href="<?php echo esc_url( get_permalink( $post ) ); ?>"><?php echo esc_html( get_the_title( $post ) ); ?></a></h3>
                <?php if ( $with_excerpt ) : ?>
                        <p class="bp-row__excerpt"><?php echo esc_html( wp_trim_words( wp_strip_all_tags( $post->post_content ), 24, '…' ) ); ?></p>
                <?php endif; ?>
                <?php echo bilgiport_entry_meta( $post ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
        </article>
        <?php
        return (string) ob_get_clean();
}

/**
 * Video kartı döndürür.
 *
 * @param WP_Post $post Gönderi.
 * @return string Biçimlendirme.
 */
function bilgiport_render_video_card( WP_Post $post ): string {
        $views = (int) get_post_meta( $post->ID, '_bilgiport_views', true );
        $thumb = get_the_post_thumbnail( $post, 'bilgiport-card', array( 'loading' => 'lazy' ) );

        ob_start();
        ?>
        <a class="bp-video-card" href="<?php echo esc_url( get_permalink( $post ) ); ?>">
                <span class="bp-video-card__thumb">
                        <?php
                        if ( $thumb ) {
                                echo $thumb; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the_post_thumbnail güvenlidir.
                        } else {
                                echo '<span class="bp-video-card__placeholder">' . bilgiport_icon( 'video', 34 ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                        }
                        if ( $views > 0 ) {
                                printf(
                                        '<span class="bp-video-card__views">%1$s %2$s</span>',
                                        esc_html( number_format_i18n( $views ) ),
                                        esc_html__( 'görüntüleme', 'bilgiport' )
                                );
                        }
                        ?>
                </span>
                <span class="bp-video-card__body">
                        <span class="bp-video-card__title"><?php echo esc_html( get_the_title( $post ) ); ?></span>
                        <span class="bp-meta">
                                <span><?php echo esc_html( get_the_author_meta( 'display_name', $post->post_author ) ); ?></span>
                                <span aria-hidden="true">·</span>
                                <time datetime="<?php echo esc_attr( get_the_date( 'c', $post ) ); ?>"><?php echo esc_html( bilgiport_time_short( $post ) ); ?></time>
                        </span>
                </span>
        </a>
        <?php
        return (string) ob_get_clean();
}

/**
 * Fotoğraf kartı döndürür (lightbox veri öznitelikleriyle).
 *
 * @param WP_Post $post Gönderi.
 * @return string Biçimlendirme.
 */
function bilgiport_render_photo_card( WP_Post $post ): string {
        $thumb_id = (int) get_post_thumbnail_id( $post );
        if ( ! $thumb_id ) {
                return '';
        }

        $full    = wp_get_attachment_image_url( $thumb_id, 'full' );
        $license = get_post_meta( $post->ID, '_bilgiport_license', true );
        $license = $license ?: __( 'Serbest lisans', 'bilgiport' );
        $author  = get_the_author_meta( 'display_name', $post->post_author );

        ob_start();
        ?>
        <figure class="bp-photo-card"
                data-full="<?php echo esc_url( $full ); ?>"
                data-title="<?php echo esc_attr( get_the_title( $post ) ); ?>"
                data-meta="<?php echo esc_attr( sprintf( '%1$s · %2$s', $author, $license ) ); ?>"
                data-download="<?php echo esc_url( $full ); ?>"
                tabindex="0"
                role="button"
                aria-label="<?php echo esc_attr( sprintf( '%1$s: %2$s', __( 'Büyüt', 'bilgiport' ), get_the_title( $post ) ) ); ?>"
        >
                <?php echo wp_get_attachment_image( $thumb_id, 'bilgiport-photo', false, array( 'loading' => 'lazy' ) ); ?>
                <figcaption class="bp-photo-card__overlay">
                        <span class="bp-photo-card__title"><?php echo esc_html( get_the_title( $post ) ); ?></span>
                        <span class="bp-photo-card__meta">
                                <span><?php echo esc_html( $author ); ?></span>
                                <span class="bp-photo-card__license"><?php echo esc_html( $license ); ?></span>
                        </span>
                </figcaption>
        </figure>
        <?php
        return (string) ob_get_clean();
}

/**
 * HTML'in yalnızca metin düğümlerine işlem uygular (etiket içeriği korunur).
 *
 * @param string   $html     Girdi HTML.
 * @param callable $callback Metin düğümüne uygulanacak işlev.
 * @return string İşlenmiş HTML.
 */
function bilgiport_map_text_nodes( string $html, callable $callback ): string {
        $parts = preg_split( '/(<[^>]+>)/', $html, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY );

        if ( ! is_array( $parts ) ) {
                return $html;
        }

        foreach ( $parts as &$part ) {
                if ( '' === $part || '<' === $part[0] ) {
                        continue;
                }
                $part = (string) $callback( $part );
        }
        unset( $part );

        return implode( '', $parts );
}

/**
 * Hashtag'leri taksonomi arşiv bağlantılarına dönüştürür.
 *
 * @param string $html Kaçışlanmış HTML.
 * @return string Bağlantılı HTML.
 */
function bilgiport_linkify_hashtags( string $html ): string {
        return bilgiport_map_text_nodes(
                $html,
                static function ( string $text ): string {
                        return (string) preg_replace_callback(
                                '/(?<![\w&])#([\p{L}\p{N}_]{1,60})/u',
                                static function ( array $m ): string {
                                        $tag  = $m[1];
                                        $term = get_term_by( 'name', $tag, 'bilgiport_status_tag' );

                                        if ( $term && ! is_wp_error( $term ) ) {
                                                $url = get_term_link( $term );
                                        } else {
                                                // Etiket henüz yoksa site içi aramaya yönlendir (Brave esintisi).
                                                $url = add_query_arg( 's', '#' . $tag, home_url( '/' ) );
                                        }

                                        return sprintf(
                                                '<a class="hashtag" href="%s">%s</a>',
                                                esc_url( $url ),
                                                esc_html( '#' . $tag )
                                        );
                                },
                                $text
                        );
                }
        );
}

/**
 * Sosyal gönderisi içeriği: filtre uygulanmış + hashtag bağlantılı.
 *
 * @param WP_Post $post Gönderi.
 * @return string Biçimlendirme.
 */
function bilgiport_status_content( WP_Post $post ): string {
        $html = apply_filters( 'the_content', $post->post_content );
        return bilgiport_linkify_hashtags( $html );
}

/**
 * Sosyal gönderi kartı döndürür (salt okunur).
 *
 * @param WP_Post $post Gönderi.
 * @return string Biçimlendirme.
 */
function bilgiport_render_status_card( WP_Post $post ): string {
        $author = get_userdata( $post->post_author );

        ob_start();
        ?>
        <article class="bp-status" id="gonderi-<?php echo esc_attr( (string) $post->ID ); ?>">
                <span class="bp-status__avatar"><?php echo get_avatar( $post->post_author, 48 ); ?></span>
                <div class="bp-status__main">
                        <header class="bp-status__head">
                                <?php if ( $author ) : ?>
                                        <span class="bp-status__name"><?php echo esc_html( $author->display_name ); ?></span>
                                        <span class="bp-status__handle">@<?php echo esc_html( $author->user_nicename ); ?></span>
                                <?php endif; ?>
                                <span class="bp-status__dot" aria-hidden="true">·</span>
                                <a class="bp-status__time" href="<?php echo esc_url( get_permalink( $post ) ); ?>"><time datetime="<?php echo esc_attr( get_the_date( 'c', $post ) ); ?>"><?php echo esc_html( bilgiport_time_short( $post ) ); ?></time></a>
                        </header>
                        <div class="bp-status__content bp-prose bp-prose--status"><?php echo bilgiport_status_content( $post ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- güvenli filtre zinciri. ?></div>
                        <?php if ( has_post_thumbnail( $post ) ) : ?>
                                <a class="bp-status__media" href="<?php echo esc_url( get_permalink( $post ) ); ?>"><?php echo get_the_post_thumbnail( $post, 'large' ); ?></a>
                        <?php endif; ?>
                        <footer class="bp-status__actions">
                                <button type="button" class="bp-status__action" data-copy="<?php echo esc_url( get_permalink( $post ) ); ?>">
                                        <?php echo bilgiport_icon( 'link', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                        <span><?php esc_html_e( 'Bağlantıyı kopyala', 'bilgiport' ); ?></span>
                                </button>
                        </footer>
                </div>
        </article>
        <?php
        return (string) ob_get_clean();
}

/**
 * Taksonomi çipleri döndürür (aktif terim işaretli).
 *
 * @param string $taxonomy Taksonomi.
 * @return string Biçimlendirme (boşsa '').
 */
function bilgiport_term_chips( string $taxonomy ): string {
        $terms = get_terms(
                array(
                        'taxonomy'   => $taxonomy,
                        'hide_empty' => true,
                        'number'     => 16,
                )
        );

        if ( is_wp_error( $terms ) || empty( $terms ) ) {
                return '';
        }

        $html = '<div class="bp-chips">';
        foreach ( $terms as $term ) {
                $active = ( is_tax( $taxonomy, $term->term_id ) ) ? ' is-active' : '';
                $html  .= sprintf(
                        '<a class="bp-chip%1$s" href="%2$s">%3$s<span class="bp-chip__count">%4$s</span></a>',
                        esc_attr( $active ),
                        esc_url( get_term_link( $term ) ),
                        esc_html( $term->name ),
                        esc_html( (string) $term->count )
                );
        }
        $html .= '</div>';

        return $html;
}

/**
 * Sayfalama bağlantıları.
 *
 * @param WP_Query|null $query Özel sorgu (null: ana döngü).
 */
function bilgiport_pagination( ?WP_Query $query = null ): void {
        if ( $query ) {
                $links = paginate_links(
                        array(
                                'total'     => (int) $query->max_num_pages,
                                'current'   => max( 1, (int) $query->get( 'paged' ) ),
                                'prev_text' => __( 'Önceki', 'bilgiport' ),
                                'next_text' => __( 'Sonraki', 'bilgiport' ),
                                'type'      => 'plain',
                        )
                );
        } else {
                $links = the_posts_pagination(
                        array(
                                'mid_size'  => 1,
                                'prev_text' => __( 'Önceki', 'bilgiport' ),
                                'next_text' => __( 'Sonraki', 'bilgiport' ),
                                'echo'      => false,
                        )
                );
        }

        if ( $links ) {
                echo '<nav class="bp-pagination" aria-label="' . esc_attr__( 'Sayfalama', 'bilgiport' ) . '">' . $links . '</nav>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- paginate_links güvenlidir.
        }
}

/**
 * Arama metnini metin düğümlerinde vurgular.
 *
 * @param string $text Kaçışlanmış metin/HTML.
 * @return string Vurgulanmış HTML.
 */
function bilgiport_highlight_query( string $text ): string {
        $q = get_search_query();
        if ( '' === $q ) {
                return $text;
        }

        $terms = array_filter( array_map( 'trim', preg_split( '/\s+/', $q ) ) );

        return bilgiport_map_text_nodes(
                $text,
                static function ( string $node ) use ( $terms ): string {
                        foreach ( $terms as $term ) {
                                $pattern = '/' . preg_quote( esc_html( $term ), '/' ) . '/iu';
                                $node    = (string) preg_replace( $pattern, '<mark>$0</mark>', $node );
                        }
                        return $node;
                }
        );
}

/**
 * Video adresini gizlilik odaklı (youtube-nocookie) iframe'e dönüştürür.
 *
 * @param string $url Video adresi.
 * @return string iframe biçimlendirmesi veya boş metin.
 */
function bilgiport_video_embed( string $url ): string {
        if ( '' === $url ) {
                return '';
        }

        $parts = wp_parse_url( $url );
        if ( ! $parts || empty( $parts['host'] ) ) {
                return '';
        }

        $host = strtolower( preg_replace( '/^www\./i', '', $parts['host'] ) );
        $path = $parts['path'] ?? '';
        parse_str( $parts['query'] ?? '', $query_args );
        $src = '';

        if ( 'youtu.be' === $host || str_contains( $host, 'youtube.com' ) ) {
                $id = '';
                if ( 'youtu.be' === $host ) {
                        $id = ltrim( $path, '/' );
                } elseif ( preg_match( '#/embed/([\w\-]+)#', $path, $m ) ) {
                        $id = $m[1];
                } elseif ( ! empty( $query_args['v'] ) ) {
                        $id = (string) $query_args['v'];
                }

                if ( ! preg_match( '/^[\w\-]{6,20}$/', (string) $id ) ) {
                        return '';
                }

                $src = 'https://www.youtube-nocookie.com/embed/' . rawurlencode( $id ) . '?rel=0';
        } elseif ( str_contains( $host, 'vimeo.com' ) ) {
                if ( ! preg_match( '#/(\d{4,})#', $path, $m ) ) {
                        return '';
                }
                $src = 'https://player.vimeo.com/video/' . rawurlencode( $m[1] );
        } else {
                return '';
        }

        return sprintf(
                '<iframe src="%1$s" title="%2$s" loading="lazy" allowfullscreen allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" frameborder="0"></iframe>',
                esc_url( $src ),
                esc_attr__( 'Gömülü video oynatıcı', 'bilgiport' )
        );
}

/**
 * Önceki / Sonraki gezinme bloğu döndürür (aynı içerik tipinde, zamana göre).
 *
 * @param WP_Post|null $post Gönderi (null: döngüdeki).
 * @return string Biçimlendirme (iki yön de boşsa '').
 */
function bilgiport_post_navigation( ?WP_Post $post = null ): string {
        $post = $post ?: get_post();

        if ( ! bilgiport_features()['post_nav'] ) {
                return '';
        }

        $prev = get_previous_post();
        $next = get_next_post();

        if ( ! $prev && ! $next ) {
                return '';
        }

        $item = static function ( ?WP_Post $nav_post, string $direction, string $dir_label, string $icon ): string {
                if ( ! $nav_post instanceof WP_Post ) {
                        return '<div class="bp-postnav__item bp-postnav__item--' . esc_attr( $direction ) . ' is-empty" aria-hidden="true"></div>';
                }

                return sprintf(
                        '<a class="bp-postnav__item bp-postnav__item--%1$s" href="%2$s"><span class="bp-postnav__dir">%3$s %4$s</span><span class="bp-postnav__title">%5$s</span></a>',
                        esc_attr( $direction ),
                        esc_url( get_permalink( $nav_post ) ),
                        $icon, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                        esc_html( $dir_label ),
                        esc_html( get_the_title( $nav_post ) )
                );
        };

        $html  = '<nav class="bp-postnav" aria-label="' . esc_attr__( 'Gönderi gezinme', 'bilgiport' ) . '">';
        $html .= $item( $prev instanceof WP_Post ? $prev : null, 'prev', __( 'Önceki', 'bilgiport' ), bilgiport_icon( 'arrow-left', 14 ) );
        $html .= $item( $next instanceof WP_Post ? $next : null, 'next', __( 'Sonraki', 'bilgiport' ), bilgiport_icon( 'arrow-right', 14 ) );
        $html .= '</nav>';

        return $html;
}

/**
 * Sosyal akış bölümünü (3 kolon: ray + akış + yan panel) çıktılar.
 * Arşiv şablonu ve sayfa şablonu bu ortak düzeni kullanır.
 *
 * @param WP_Query $feed   Sosyal gönderi sorgusu.
 * @param string   $heading Başlık.
 */
function bilgiport_render_social_section( WP_Query $feed, string $heading ): void {
        ?>
        <div class="bp-social__layout">
                <nav class="bp-social__rail" aria-label="<?php esc_attr_e( 'Sosyal gezinme', 'bilgiport' ); ?>">
                        <span class="bp-social__rail-item is-active"><?php echo bilgiport_icon( 'home', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( 'Ana akış', 'bilgiport' ); ?></span>
                        <a class="bp-social__rail-item" href="<?php echo esc_url( bilgiport_portal_url( 'enc' ) ); ?>"><?php echo bilgiport_icon( 'compass', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( 'Ansiklopedi', 'bilgiport' ); ?></a>
                        <a class="bp-social__rail-item" href="<?php echo esc_url( bilgiport_portal_url( 'video' ) ); ?>"><?php echo bilgiport_icon( 'video', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( 'Video', 'bilgiport' ); ?></a>
                        <a class="bp-social__rail-item" href="<?php echo esc_url( bilgiport_portal_url( 'gallery' ) ); ?>"><?php echo bilgiport_icon( 'camera', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( 'Fotoğraflar', 'bilgiport' ); ?></a>
                        <?php if ( current_user_can( 'edit_posts' ) ) : ?>
                                <a class="bp-social__rail-item" href="<?php echo esc_url( add_query_arg( 'type', 'status', bilgiport_editor_url() ) ); ?>"><?php echo bilgiport_icon( 'edit', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( 'Editörde yaz', 'bilgiport' ); ?></a>
                        <?php endif; ?>
                </nav>

                <section class="bp-social__feed">
                        <header class="bp-social__head">
                                <h1><?php echo esc_html( $heading ); ?></h1>
                                <?php if ( current_user_can( 'edit_posts' ) ) : ?>
                                        <a class="bp-btn bp-btn--accent" href="<?php echo esc_url( add_query_arg( 'type', 'status', bilgiport_editor_url() ) ); ?>">
                                                <?php echo bilgiport_icon( 'edit', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                                <?php esc_html_e( 'Editörde gönderi yaz', 'bilgiport' ); ?>
                                        </a>
                                <?php elseif ( ! is_user_logged_in() ) : ?>
                                        <a class="bp-btn bp-btn--ghost" href="<?php echo esc_url( wp_login_url( get_permalink() ) ); ?>">
                                                <?php esc_html_e( 'Giriş yap', 'bilgiport' ); ?>
                                        </a>
                                <?php endif; ?>
                        </header>

                        <?php if ( $feed->have_posts() ) : ?>
                                <div class="bp-feed">
                                        <?php
                                        while ( $feed->have_posts() ) :
                                                $feed->the_post();
                                                echo bilgiport_render_status_card( get_post() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                                        endwhile;
                                        wp_reset_postdata();
                                        ?>
                                </div>
                                <?php bilgiport_pagination( is_archive() || is_tax() ? null : $feed ); ?>
                        <?php else : ?>
                                <div class="bp-panel bp-empty">
                                        <?php echo bilgiport_icon( 'users', 40 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                        <p><?php esc_html_e( 'Akış henüz boş. İlk gönderiyi editörle yazın!', 'bilgiport' ); ?></p>
                                </div>
                        <?php endif; ?>
                </section>

                <aside class="bp-social__side">
                        <section class="bp-panel">
                                <h2><?php echo bilgiport_icon( 'info', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( 'Akış hakkında', 'bilgiport' ); ?></h2>
                                <p><?php esc_html_e( 'Gönderiler yönetici tarafından yayınlanır; ziyaretçiler akışı okur ve bağlantıları paylaşabilir.', 'bilgiport' ); ?></p>
                        </section>
                </aside>
        </div>
        <?php
}

/**
 * Arşiv başlıklarını sadeleştirir: "Arşivler: Videolar" yerine "Videolar",
 * "Kategori: Coğrafya" yerine "Coğrafya" biçiminde gösterir.
 *
 * @param string $title Varsayılan başlık.
 * @return string Sadeleştirilmiş başlık.
 */
function bilgiport_archive_title( $title ): string {
        $queried = get_queried_object();

        if ( is_category() || is_tag() || is_tax() ) {
                if ( $queried instanceof WP_Term ) {
                        return $queried->name;
                }
        }

        if ( is_post_type_archive() ) {
                return (string) post_type_archive_title( '', false );
        }

        return wp_strip_all_tags( (string) $title );
}
add_filter( 'get_the_archive_title', 'bilgiport_archive_title' );

/**
 * Yetkili kullanıcılar için düzenleme bağlantısı.
 *
 * @param WP_Post $post Gönderi.
 * @return string URL (yetki yoksa boş).
 */
function bilgiport_edit_link( WP_Post $post ): string {
        if ( ! current_user_can( 'edit_post', $post->ID ) ) {
                return '';
        }

        $editor_page = bilgiport_page_id_by_template( 'page-templates/tpl-editor.php' );

        if ( $editor_page ) {
                return add_query_arg( 'edit', $post->ID, get_permalink( $editor_page ) );
        }

        return (string) get_edit_post_link( $post->ID, 'raw' );
}
