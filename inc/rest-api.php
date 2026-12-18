<?php
/**
 * REST API uç noktaları: yazım editörü kayıt servisi ve editör yapılandırması.
 *
 * @package BilgiPort
 */

if ( ! defined( 'ABSPATH' ) ) {
        exit;
}

/**
 * Editörün kaydedebileceği içerik türleri haritası.
 *
 * @return array<string,array{post_type:string,tax:string}>
 */
function bilgiport_compose_types(): array {
        return array(
                'post'   => array(
                        'post_type' => 'post',
                        'tax'       => 'category',
                ),
                'video'  => array(
                        'post_type' => 'bilgiport_video',
                        'tax'       => 'bilgiport_video_cat',
                ),
                'photo'  => array(
                        'post_type' => 'bilgiport_photo',
                        'tax'       => 'bilgiport_photo_cat',
                ),
                'status' => array(
                        'post_type' => 'bilgiport_status',
                        'tax'       => 'bilgiport_status_tag',
                ),
        );
}

/**
 * REST uç noktalarını kaydeder.
 */
function bilgiport_register_rest_routes(): void {
        register_rest_route(
                'bilgiport/v1',
                '/compose',
                array(
                        'methods'             => WP_REST_Server::CREATABLE,
                        'permission_callback' => 'bilgiport_compose_permission',
                        'callback'            => 'bilgiport_rest_compose',
                        'args'                => array(
                                'id'         => array(
                                        'required'          => false,
                                        'type'              => 'integer',
                                        'sanitize_callback' => 'absint',
                                ),
                                'title'      => array(
                                        'required'          => false,
                                        'type'              => 'string',
                                        'sanitize_callback' => 'sanitize_text_field',
                                ),
                                'html'       => array(
                                        'required'          => true,
                                        'type'              => 'string',
                                        'sanitize_callback' => 'wp_kses_post',
                                ),
                                'type'       => array(
                                        'required'          => true,
                                        'type'              => 'string',
                                        'sanitize_callback' => 'sanitize_key',
                                ),
                                'status'     => array(
                                        'required'          => false,
                                        'type'              => 'string',
                                        'sanitize_callback' => 'sanitize_key',
                                ),
                                'categories' => array(
                                        'required'          => false,
                                        'type'              => 'array',
                                        'sanitize_callback' => static function ( $value ): array {
                                                return array_filter( array_map( 'absint', (array) $value ) );
                                        },
                                ),
                                'tags'       => array(
                                        'required'          => false,
                                        'type'              => 'string',
                                        'sanitize_callback' => 'sanitize_text_field',
                                ),
                                'excerpt'    => array(
                                        'required'          => false,
                                        'type'              => 'string',
                                        'sanitize_callback' => 'sanitize_textarea_field',
                                ),
                                'featured'   => array(
                                        'required'          => false,
                                        'type'              => 'integer',
                                        'sanitize_callback' => 'absint',
                                ),
                                'videoUrl'   => array(
                                        'required'          => false,
                                        'type'              => 'string',
                                        'sanitize_callback' => 'esc_url_raw',
                                ),
                                'license'    => array(
                                        'required'          => false,
                                        'type'              => 'string',
                                        'sanitize_callback' => 'sanitize_text_field',
                                ),
                        ),
                )
        );
}
add_action( 'rest_api_init', 'bilgiport_register_rest_routes' );

/**
 * Canlı arama uç noktasını kaydeder (herkese açık).
 */
function bilgiport_register_search_route(): void {
        register_rest_route(
                'bilgiport/v1',
                '/search',
                array(
                        'methods'             => WP_REST_Server::READABLE,
                        'permission_callback' => '__return_true',
                        'callback'            => 'bilgiport_rest_search',
                        'args'                => array(
                                's'     => array(
                                        'required'          => true,
                                        'type'              => 'string',
                                        'sanitize_callback' => 'sanitize_text_field',
                                ),
                                'limit' => array(
                                        'required'          => false,
                                        'type'              => 'integer',
                                        'default'           => 6,
                                        'sanitize_callback' => 'absint',
                                ),
                        ),
                )
        );
}
add_action( 'rest_api_init', 'bilgiport_register_search_route' );

/**
 * Canlı arama sonuçlarını döndürür.
 *
 * @param WP_REST_Request $request İstek.
 * @return WP_REST_Response
 */
function bilgiport_rest_search( WP_REST_Request $request ) {
        $term  = trim( (string) $request->get_param( 's' ) );
        $limit = min( 10, max( 1, (int) $request->get_param( 'limit' ) ) );

        if ( mb_strlen( $term ) < 2 ) {
                return rest_ensure_response( array( 'items' => array(), 'total' => 0 ) );
        }

        $query = new WP_Query(
                array(
                        'post_type'           => array( 'post', 'page', 'bilgiport_video', 'bilgiport_photo', 'bilgiport_status' ),
                        'post_status'         => 'publish',
                        's'                   => $term,
                        'posts_per_page'      => $limit,
                        'no_found_rows'       => true,
                        'ignore_sticky_posts' => true,
                )
        );

        $items = array();

        foreach ( $query->posts as $post ) {
                $thumb_id = (int) get_post_thumbnail_id( $post );
                $kind     = bilgiport_post_kind( $post );

                $items[] = array(
                        'id'    => (int) $post->ID,
                        'title' => html_entity_decode( get_the_title( $post ), ENT_QUOTES, 'UTF-8' ),
                        'url'   => get_permalink( $post ),
                        'kind'  => $kind['key'],
                        'kindLabel' => $kind['label'],
                        'date'  => date_i18n( 'j F Y', (int) get_post_time( 'U', true, $post ) ),
                        'thumb' => $thumb_id ? (string) wp_get_attachment_image_url( $thumb_id, 'bilgiport-card' ) : '',
                );
        }

        return rest_ensure_response(
                array(
                        'items' => $items,
                        'total' => count( $items ),
                )
        );
}

/**
 * Kayıt izni: oturum açık ve en az katkıda bulunan düzeyinde.
 *
 * @return bool
 */
function bilgiport_compose_permission(): bool {
        return is_user_logged_in() && current_user_can( 'edit_posts' );
}

/**
 * Editörden gelen içeriği kaydeder (yeni veya mevcut).
 *
 * @param WP_REST_Request $request İstek.
 * @return WP_REST_Response|WP_Error
 */
function bilgiport_rest_compose( WP_REST_Request $request ) {
        $type = (string) $request->get_param( 'type' );
        $map  = bilgiport_compose_types();

        if ( ! isset( $map[ $type ] ) ) {
                return new WP_Error(
                        'bilgiport_invalid_type',
                        __( 'Geçersiz içerik türü.', 'bilgiport' ),
                        array( 'status' => 400 )
                );
        }

        $conf  = $map[ $type ];
        $title = (string) $request->get_param( 'title' );
        $html  = (string) $request->get_param( 'html' );

        if ( '' === trim( $title ) ) {
                if ( 'status' === $type ) {
                        $title = wp_trim_words( wp_strip_all_tags( $html ), 8, '…' );
                } else {
                        $title = __( 'Başlıksız içerik', 'bilgiport' );
                }
        }

        // Sosyal gönderileri metin düzleminde tut; ayrıca karakter sınırını doğrula.
        if ( 'status' === $type ) {
                $limit = bilgiport_sanitize_char_limit( get_theme_mod( 'bilgiport_status_limit', 500 ) );
                $plain = wp_strip_all_tags( $html );

                if ( mb_strlen( $plain ) > $limit ) {
                        return new WP_Error(
                                'bilgiport_status_too_long',
                                sprintf(
                                        /* translators: %d: Karakter sınırı. */
                                        __( 'Sosyal gönderisi %d karakteri aşamaz.', 'bilgiport' ),
                                        $limit
                                ),
                                array( 'status' => 400 )
                        );
                }
        }

        $wanted_status = ( 'draft' === $request->get_param( 'status' ) ) ? 'draft' : 'publish';
        $can_publish   = current_user_can( 'publish_posts' );
        $post_status   = ( 'publish' === $wanted_status ) ? ( $can_publish ? 'publish' : 'pending' ) : 'draft';

        $postarr = array(
                'post_title'   => $title,
                'post_content' => $html,
                'post_status'  => $post_status,
                'post_type'    => $conf['post_type'],
                'post_excerpt' => (string) $request->get_param( 'excerpt' ),
        );

        $editing_id = absint( $request->get_param( 'id' ) );

        if ( $editing_id > 0 ) {
                $existing = get_post( $editing_id );

                if (
                        ! $existing instanceof WP_Post
                        || $existing->post_type !== $conf['post_type']
                        || ! current_user_can( 'edit_post', $editing_id )
                ) {
                        return new WP_Error(
                                'bilgiport_forbidden',
                                __( 'Bu içeriği düzenleme yetkiniz yok.', 'bilgiport' ),
                                array( 'status' => 403 )
                        );
                }

                $postarr['ID'] = $editing_id;
                $post_id       = wp_update_post( $postarr, true );
        } else {
                $postarr['post_author'] = get_current_user_id();
                $post_id                = wp_insert_post( $postarr, true );
        }

        if ( is_wp_error( $post_id ) ) {
                return $post_id;
        }

        // Kategoriler: yalnızca geçerli terimler.
        $cat_ids = array_map( 'absint', (array) $request->get_param( 'categories' ) );
        $cat_ids = array_filter( $cat_ids );

        if ( ! empty( $cat_ids ) ) {
                $valid = array();

                foreach ( $cat_ids as $term_id ) {
                        $term = get_term( $term_id, $conf['tax'] );
                        if ( $term instanceof WP_Term ) {
                                $valid[] = $term_id;
                        }
                }

                if ( ! empty( $valid ) ) {
                        wp_set_object_terms( $post_id, $valid, $conf['tax'], false );
                }
        }

        // Etiketler.
        $tags_raw = (string) $request->get_param( 'tags' );
        $tags     = array_filter( array_map( 'trim', explode( ',', $tags_raw ) ) );

        if ( ! empty( $tags ) ) {
                wp_set_object_terms( $post_id, array_values( $tags ), $conf['tax'], false );
        }

        // Sosyal gönderisi: içerikten hashtag topla.
        if ( 'status' === $type ) {
                $hashtags = bilgiport_extract_hashtags( $html );
                if ( ! empty( $hashtags ) ) {
                        wp_set_object_terms( $post_id, $hashtags, 'bilgiport_status_tag', false );
                }
        }

        // Tür özel meta alanları.
        if ( 'video' === $type ) {
                $video_url = (string) $request->get_param( 'videoUrl' );
                if ( '' !== $video_url ) {
                        update_post_meta( $post_id, '_bilgiport_video_url', $video_url );
                }
        }

        if ( 'photo' === $type ) {
                $license = (string) $request->get_param( 'license' );
                update_post_meta( $post_id, '_bilgiport_license', $license ?: __( 'Serbest lisans', 'bilgiport' ) );
        }

        // Öne çıkan görsel.
        $featured = absint( $request->get_param( 'featured' ) );
        if ( $featured && wp_attachment_is_image( $featured ) ) {
                set_post_thumbnail( $post_id, $featured );
        }

        $status = get_post_status( $post_id );
        $link   = 'publish' === $status ? get_permalink( $post_id ) : '';

        return rest_ensure_response(
                array(
                        'id'       => (int) $post_id,
                        'status'   => $status,
                        'link'     => $link,
                        'editLink' => (string) get_edit_post_link( $post_id, 'raw' ),
                        'message'  => 'publish' === $status
                                ? __( 'İçerik yayınlandı.', 'bilgiport' )
                                : ( 'pending' === $status
                                        ? __( 'İçerik incelemeye gönderildi.', 'bilgiport' )
                                        : __( 'Taslak kaydedildi.', 'bilgiport' ) ),
                )
        );
}

/**
 * Metinden hashtag etiketlerini çıkarır.
 *
 * @param string $html İçerik.
 * @return string[] En fazla 12 hashtag.
 */
function bilgiport_extract_hashtags( string $html ): array {
        $text = wp_strip_all_tags( $html );

        if ( ! preg_match_all( '/(?<![\w&])#([\p{L}\p{N}_]{1,60})/u', $text, $matches ) ) {
                return array();
        }

        return array_slice( array_unique( $matches[1] ), 0, 12 );
}

/**
 * Editör JS uygulaması için yapılandırma yükü.
 *
 * @return array{}
 */
function bilgiport_editor_config(): array {
        $term_map = array(
                'post'   => 'category',
                'video'  => 'bilgiport_video_cat',
                'photo'  => 'bilgiport_photo_cat',
                'status' => 'bilgiport_status_tag',
        );

        $labels = array(
                'post'   => __( 'Madde (ansiklopedi)', 'bilgiport' ),
                'video'  => __( 'Video', 'bilgiport' ),
                'photo'  => __( 'Fotoğraf', 'bilgiport' ),
                'status' => __( 'Gönderi (sosyal akış)', 'bilgiport' ),
        );

        $types = array();

        foreach ( $term_map as $key => $taxonomy ) {
                $terms = get_terms(
                        array(
                                'taxonomy'   => $taxonomy,
                                'hide_empty' => false,
                                'number'     => 40,
                        )
                );

                $cats = array();
                if ( ! is_wp_error( $terms ) ) {
                        foreach ( $terms as $term ) {
                                $cats[] = array(
                                        'id'   => (int) $term->term_id,
                                        'name' => $term->name,
                                );
                        }
                }

                $types[] = array(
                        'key'   => $key,
                        'label' => $labels[ $key ],
                        'tax'   => $taxonomy,
                        'cats'  => $cats,
                );
        }

        // Düzenleme modu (?edit=ID).
        $edit_id   = isset( $_GET['edit'] ) ? absint( $_GET['edit'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- salt okunur ön yükleme.
        $edit_post = null;

        if ( $edit_id && current_user_can( 'edit_post', $edit_id ) ) {
                $post = get_post( $edit_id );

                if ( $post instanceof WP_Post ) {
                        $reverse = array(
                                'post'             => 'post',
                                'bilgiport_video'  => 'video',
                                'bilgiport_photo'  => 'photo',
                                'bilgiport_status' => 'status',
                        );

                        if ( isset( $reverse[ $post->post_type ] ) ) {
                                $type_key  = $reverse[ $post->post_type ];
                                $edit_post = array(
                                        'id'       => (int) $post->ID,
                                        'title'    => $post->post_title,
                                        'html'     => $post->post_content,
                                        'type'     => $type_key,
                                        'excerpt'  => $post->post_excerpt,
                                        'featured' => (int) get_post_thumbnail_id( $post ),
                                        'videoUrl' => (string) get_post_meta( $post->ID, '_bilgiport_video_url', true ),
                                        'license'  => (string) get_post_meta( $post->ID, '_bilgiport_license', true ),
                                        'status'   => $post->post_status,
                                        'terms'    => array_map(
                                                'absint',
                                                wp_list_pluck(
                                                        wp_get_object_terms( $post->ID, $term_map[ $type_key ], array( 'fields' => 'all' ) ),
                                                        'term_id'
                                                )
                                        ),
                                );
                        }
                }
        }

        $preselect = '';
        if ( isset( $_GET['type'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
                $candidate = sanitize_key( wp_unslash( $_GET['type'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
                if ( isset( $term_map[ $candidate ] ) ) {
                        $preselect = $candidate;
                }
        }

        $editor_options = get_option(
                'bilgiport_editor_options',
                array(
                        'font'     => 'Noto Sans',
                        'size'     => '12pt',
                        'autosave' => 20,
                )
        );

        $editor_options = wp_parse_args(
                is_array( $editor_options ) ? $editor_options : array(),
                array(
                        'font'     => 'Noto Sans',
                        'size'     => '12pt',
                        'autosave' => 20,
                )
        );

        $current_user = wp_get_current_user();

        return array(
                'restUrl'       => esc_url_raw( rest_url( 'bilgiport/v1/compose' ) ),
                'nonce'         => wp_create_nonce( 'wp_rest' ),
                'mediaEnabled'  => current_user_can( 'upload_files' ),
                'charLimit'     => bilgiport_sanitize_char_limit( get_theme_mod( 'bilgiport_status_limit', 500 ) ),
                'types'         => $types,
                'editPost'      => $edit_post,
                'preselectType' => $preselect,
                'homeUrl'       => home_url( '/' ),
                'defaults'      => array(
                        'font'     => sanitize_text_field( (string) $editor_options['font'] ),
                        'size'     => sanitize_text_field( (string) $editor_options['size'] ),
                        'autosave' => absint( $editor_options['autosave'] ),
                ),
                'profile'       => array(
                        'avatarUrl'    => esc_url_raw( rest_url( 'bilgiport/v1/profile-avatar' ) ),
                        'linksUrl'     => esc_url_raw( rest_url( 'bilgiport/v1/profile-links' ) ),
                        'mediaEnabled' => current_user_can( 'upload_files' ),
                        'links'        => bilgiport_get_social_links( (int) $current_user->ID ),
                        'hasAvatar'    => (bool) get_user_meta( (int) $current_user->ID, 'bilgiport_avatar_url', true ),
                        'avatarSrc'    => esc_url_raw( bilgiport_profile_avatar_url( (int) $current_user->ID ) ?: get_avatar_url( (int) $current_user->ID, array( 'size' => 128 ) ) ),
                        'verified'     => (bool) get_user_meta( (int) $current_user->ID, 'bilgiport_verified', true ),
                        'i18n'         => array(
                                'changeImage'  => __( 'Görseli değiştir', 'bilgiport' ),
                                'removeImage'  => __( 'Görseli kaldır', 'bilgiport' ),
                                'uploading'    => __( 'Görsel yükleniyor…', 'bilgiport' ),
                                'saved'        => __( 'Profil görseli güncellendi.', 'bilgiport' ),
                                'removed'      => __( 'Profil görseli kaldırıldı.', 'bilgiport' ),
                                'removedError' => __( 'Görsel kaldırılamadı.', 'bilgiport' ),
                                'invalidType'  => __( 'Yalnızca animasyonlu GIF, WebP ve JPEG XL (.jxl / .jpxl) kabul edilir.', 'bilgiport' ),
                                'exactSize'    => __( 'Görsel tam olarak 128×128 piksel olmalıdır.', 'bilgiport' ),
                                'animatedGif'  => __( 'GIF dosyası animasyonlu değil.', 'bilgiport' ),
                                'notAnimated'  => __( 'GIF animasyonlu değil veya bozuk.', 'bilgiport' ),
                                'pickFile'     => __( 'Dosya seç veya buraya sürükle', 'bilgiport' ),
                                'tabLibrary'   => __( 'Ortam Kütüphanesi', 'bilgiport' ),
                                'tabUpload'    => __( 'Yükle', 'bilgiport' ),
                                'useImage'     => __( 'Bu görseli kullan', 'bilgiport' ),
                                'rules'        => __( 'Tam 128×128 px boyutunda olmalıdır; yalnızca animasyonlu GIF, WebP ve JPEG XL (.jxl / .jpxl) kabul edilir.', 'bilgiport' ),
                                'linksSaved'   => __( 'Sosyal bağlantılar kaydedildi.', 'bilgiport' ),
                                'linkLabel'    => __( 'Başlık', 'bilgiport' ),
                                'linkUrl'      => __( 'Bağlantı adresi', 'bilgiport' ),
                                'addLink'      => __( 'Sosyal bağlantı ekle', 'bilgiport' ),
                                'save'         => __( 'Kaydet', 'bilgiport' ),
                                'error'        => __( 'İşlem başarısız. Tekrar deneyin.', 'bilgiport' ),
                        ),
                ),
                'i18n'          => array(
                        'saving'        => __( 'Kaydediliyor…', 'bilgiport' ),
                        'error'         => __( 'Kaydedilemedi. Tekrar deneyin.', 'bilgiport' ),
                        'words'         => __( 'kelime', 'bilgiport' ),
                        'chars'         => __( 'karakter', 'bilgiport' ),
                        'restored'      => __( 'Yerel taslak bulundu', 'bilgiport' ),
                        'restore'       => __( 'Geri yükle', 'bilgiport' ),
                        'discard'       => __( 'Yoksay', 'bilgiport' ),
                        'savedLocal'    => __( 'Yerel taslak kaydedildi', 'bilgiport' ),
                        'linkUrl'       => __( 'Bağlantı adresi', 'bilgiport' ),
                        'linkText'      => __( 'Bağlantı metni', 'bilgiport' ),
                        'insert'        => __( 'Ekle', 'bilgiport' ),
                        'cancel'        => __( 'Vazgeç', 'bilgiport' ),
                        'imageUrl'      => __( 'Görsel adresi', 'bilgiport' ),
                        'altText'       => __( 'Alternatif metin', 'bilgiport' ),
                        'limitReached'  => __( 'Karakter sınırı aşıldı!', 'bilgiport' ),
                        'titleRequired' => __( 'Başlık gerekli.', 'bilgiport' ),
                        'emptyContent'  => __( 'İçerik boş görünüyor.', 'bilgiport' ),
                        'clearDraft'    => __( 'Belge temizlendi.', 'bilgiport' ),
                        'noDraft'       => __( 'Yerel taslak bulunamadı.', 'bilgiport' ),
                        'downloaded'    => __( 'HTML dosyası indirildi.', 'bilgiport' ),
                        'copied'        => __( 'Kopyalandı', 'bilgiport' ),
                        'selectedImage' => __( 'Öne çıkan görsel seçildi', 'bilgiport' ),
                ),
        );
}
