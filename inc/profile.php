<?php
/**
 * Profil özellikleri: özel profil görseli (Gravatar yerine), sosyal
 * bağlantılar ve onaylı yazar rozeti.
 *
 * Profil görseli kuralları: tam 128×128 px; yalnızca animasyonlu GIF,
 * WebP ve JPEG XL (.jxl / .jpxl) kabul edilir.
 *
 * @package BilgiPort
 */

if ( ! defined( 'ABSPATH' ) ) {
        exit;
}

/**
 * Kullanıcının sosyal bağlantılarını döndürür.
 *
 * @param int $user_id Kullanıcı ID.
 * @return array<int,array{label:string,url:string}>
 */
function bilgiport_get_social_links( int $user_id ): array {
        $raw = get_user_meta( $user_id, 'bilgiport_social_links', true );

        if ( ! is_array( $raw ) ) {
                return array();
        }

        $links = array();

        foreach ( $raw as $link ) {
                if ( ! is_array( $link ) ) {
                        continue;
                }

                $label = sanitize_text_field( (string) ( $link['label'] ?? '' ) );
                $url   = esc_url_raw( (string) ( $link['url'] ?? '' ) );

                if ( '' !== $url ) {
                        $links[] = array(
                                'label' => '' !== $label ? $label : (string) wp_parse_url( $url, PHP_URL_HOST ),
                                'url'   => $url,
                        );
                }
        }

        return array_slice( $links, 0, 10 );
}

/**
 * Özel profil görselinin adresini döndürür (yoksa boş metin).
 *
 * @param int $user_id Kullanıcı ID.
 * @return string URL.
 */
function bilgiport_profile_avatar_url( int $user_id ): string {
        $url = get_user_meta( $user_id, 'bilgiport_avatar_url', true );
        return is_string( $url ) ? esc_url_raw( $url ) : '';
}

/**
 * Gravatar çağrılarını özel profil görseliyle değiştirir.
 *
 * @param array $args       Avatar argümanları.
 * @param mixed $id_or_email Kullanıcı ID, e-posta veya nesne.
 * @return array Değiştirilmiş argümanlar.
 */
function bilgiport_pre_get_avatar( array $args, $id_or_email ): array {
        if ( empty( $id_or_email ) ) {
                return $args;
        }

        $user_id = 0;

        if ( is_numeric( $id_or_email ) ) {
                $user_id = (int) $id_or_email;
        } elseif ( $id_or_email instanceof WP_User ) {
                $user_id = (int) $id_or_email->ID;
        } elseif ( is_object( $id_or_email ) && isset( $id_or_email->user_id ) ) {
                $user_id = (int) $id_or_email->user_id;
        } elseif ( is_string( $id_or_email ) && str_contains( $id_or_email, '@' ) ) {
                $user = get_user_by( 'email', $id_or_email );
                if ( $user ) {
                        $user_id = (int) $user->ID;
                }
        }

        if ( $user_id > 0 ) {
                $url = bilgiport_profile_avatar_url( $user_id );
                if ( '' !== $url ) {
                        $args['url']          = $url;
                        $args['found_avatar'] = true;
                }
        }

        return $args;
}
add_filter( 'pre_get_avatar_data', 'bilgiport_pre_get_avatar', 10, 2 );

/**
 * Onaylı yazar onay kutusunu profil ekranına ekler.
 *
 * @param WP_User $user Kullanıcı.
 */
function bilgiport_user_profile_fields( WP_User $user ): void {
        $verified = (bool) get_user_meta( $user->ID, 'bilgiport_verified', true );
        ?>
        <h2><?php esc_html_e( 'BilgiPort yazar', 'bilgiport' ); ?></h2>
        <table class="form-table" role="presentation">
                <tr>
                        <th scope="row"><?php esc_html_e( 'Onaylı yazar rozeti', 'bilgiport' ); ?></th>
                        <td>
                                <label for="bilgiport_verified">
                                        <input type="checkbox" name="bilgiport_verified" id="bilgiport_verified" value="1" <?php checked( $verified ); ?> />
                                        <?php esc_html_e( 'Yazar hover kartında onaylı yazar simgesi görünsün.', 'bilgiport' ); ?>
                                </label>
                        </td>
                </tr>
        </table>
        <?php
}
add_action( 'show_user_profile', 'bilgiport_user_profile_fields' );
add_action( 'edit_user_profile', 'bilgiport_user_profile_fields' );

/**
 * Onay rozeti tercihini kaydeder.
 *
 * @param int $user_id Kullanıcı ID.
 */
function bilgiport_user_profile_save( int $user_id ): void {
        if ( ! current_user_can( 'edit_user', $user_id ) ) {
                return;
        }

        if ( isset( $_POST['bilgiport_verified'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- WP profil ekranı nonce'u zaten doğrular.
                update_user_meta( $user_id, 'bilgiport_verified', 1 );
        } else {
                delete_user_meta( $user_id, 'bilgiport_verified' );
        }
}
add_action( 'personal_options_update', 'bilgiport_user_profile_save' );
add_action( 'edit_user_profile_update', 'bilgiport_user_profile_save' );

/* =========================================================
   REST uç noktaları
   ========================================================= */

/**
 * Profil REST uç noktalarını kaydeder.
 */
function bilgiport_register_profile_routes(): void {
        register_rest_route(
                'bilgiport/v1',
                '/profile-avatar',
                array(
                        array(
                                'methods'             => WP_REST_Server::CREATABLE,
                                'permission_callback' => 'bilgiport_profile_permission',
                                'callback'            => 'bilgiport_rest_avatar_set',
                        ),
                        array(
                                'methods'             => WP_REST_Server::DELETABLE,
                                'permission_callback' => 'bilgiport_profile_permission',
                                'callback'            => 'bilgiport_rest_avatar_remove',
                        ),
                )
        );

        register_rest_route(
                'bilgiport/v1',
                '/profile-links',
                array(
                        'methods'             => WP_REST_Server::CREATABLE,
                        'permission_callback' => 'bilgiport_profile_permission',
                        'callback'            => 'bilgiport_rest_links_set',
                        'args'                => array(
                                'links' => array(
                                        'required'          => true,
                                        'type'              => 'array',
                                        'sanitize_callback' => 'bilgiport_sanitize_links',
                                ),
                        ),
                )
        );
}
add_action( 'rest_api_init', 'bilgiport_register_profile_routes' );

/**
 * Profil izni: yalnızca kendi profilini düzenleyebilen, görsel yükleme
 * yetkisi olan kullanıcılar.
 *
 * @return bool
 */
function bilgiport_profile_permission(): bool {
        return is_user_logged_in() && current_user_can( 'upload_files' );
}

/**
 * Sosyal bağlantı listesini temizler.
 *
 * @param mixed $value Girdi.
 * @return array Temiz liste.
 */
function bilgiport_sanitize_links( $value ): array {
        if ( ! is_array( $value ) ) {
                return array();
        }

        $links = array();

        foreach ( $value as $link ) {
                if ( ! is_array( $link ) ) {
                        continue;
                }

                $url = esc_url_raw( (string) ( $link['url'] ?? '' ) );

                if ( '' === $url ) {
                        continue;
                }

                $links[] = array(
                        'label' => sanitize_text_field( (string) ( $link['label'] ?? '' ) ),
                        'url'   => $url,
                );

                if ( count( $links ) >= 10 ) {
                        break;
                }
        }

        return $links;
}

/**
 * Sosyal bağlantıları kaydeder.
 *
 * @param WP_REST_Request $request İstek.
 * @return WP_REST_Response|WP_Error
 */
function bilgiport_rest_links_set( WP_REST_Request $request ) {
        $links = $request->get_param( 'links' );
        update_user_meta( get_current_user_id(), 'bilgiport_social_links', $links );

        return rest_ensure_response(
                array(
                        'saved' => true,
                        'links' => bilgiport_get_social_links( get_current_user_id() ),
                )
        );
}

/**
 * Profil görselini kaldırır.
 *
 * @return WP_REST_Response
 */
function bilgiport_rest_avatar_remove() {
        $user_id = get_current_user_id();
        delete_user_meta( $user_id, 'bilgiport_avatar_id' );
        delete_user_meta( $user_id, 'bilgiport_avatar_url' );

        return rest_ensure_response(
                array(
                        'removed' => true,
                        'avatar'  => get_avatar_url( $user_id, array( 'size' => 128 ) ),
                )
        );
}

/**
 * Profil görseli kaydetme (ortam kitaplığı ID'si veya dosya yükleme).
 *
 * @param WP_REST_Request $request İstek.
 * @return WP_REST_Response|WP_Error
 */
function bilgiport_rest_avatar_set( WP_REST_Request $request ) {
        $user_id   = get_current_user_id();
        $files     = $request->get_file_params();
        $attach_id = absint( $request->get_param( 'attachmentId' ) );

        if ( ! empty( $files['image'] ) && is_array( $files['image'] ) ) {
                return bilgiport_handle_avatar_upload( $files['image'], $user_id );
        }

        if ( $attach_id > 0 ) {
                return bilgiport_handle_avatar_attachment( $attach_id, $user_id );
        }

        return new WP_Error(
                'bilgiport_avatar_nofile',
                __( 'Gönderilecek görsel bulunamadı.', 'bilgiport' ),
                array( 'status' => 400 )
        );
}

/**
 * Ortam kitaplığındaki bir ekin profil görseli olup olmadığını doğrular.
 *
 * @param int $attach_id Ek ID.
 * @param int $user_id   Kullanıcı ID.
 * @return WP_REST_Response|WP_Error
 */
function bilgiport_handle_avatar_attachment( int $attach_id, int $user_id ) {
        $post = get_post( $attach_id );

        if ( ! $post instanceof WP_Post || 'attachment' !== $post->post_type ) {
                return new WP_Error(
                        'bilgiport_avatar_notfound',
                        __( 'Seçilen görsel ortam kitaplığında bulunamadı.', 'bilgiport' ),
                        array( 'status' => 404 )
                );
        }

        $file = get_attached_file( $attach_id );

        if ( ! $file || ! file_exists( $file ) ) {
                return new WP_Error(
                        'bilgiport_avatar_missing',
                        __( 'Görsel dosyası sunucuda bulunamadı.', 'bilgiport' ),
                        array( 'status' => 404 )
                );
        }

        $check = bilgiport_validate_avatar_file( $file );
        if ( is_wp_error( $check ) ) {
                return $check;
        }

        return bilgiport_save_avatar( $attach_id, $file, $user_id );
}

/**
 * Doğrudan dosya yüklemesini işler.
 *
 * @param array $file    $_FILES girdisi.
 * @param int   $user_id Kullanıcı ID.
 * @return WP_REST_Response|WP_Error
 */
function bilgiport_handle_avatar_upload( array $file, int $user_id ) {
        if ( ! empty( $file['error'] ) ) {
                return new WP_Error(
                        'bilgiport_avatar_upload_error',
                        __( 'Görsel yüklenemedi (dosya hatası).', 'bilgiport' ),
                        array( 'status' => 400 )
                );
        }

        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/media.php';
        require_once ABSPATH . 'wp-admin/includes/image.php';

        $allowed = array(
                'gif'  => 'image/gif',
                'webp' => 'image/webp',
                'jxl'  => 'image/jxl',
                'jpxl' => 'image/jxl',
        );

        $overrides = array(
                'mimes'            => $allowed,
                'test_form'        => false,
                'test_type'        => false, // Türlük ve içerik doğrulaması bilgiport_validate_avatar_file içinde yapılır.
                'unique_filename'  => true,
        );

        $moved = wp_handle_upload( $file, $overrides );

        if ( ! is_array( $moved ) || isset( $moved['error'] ) ) {
                $message = is_array( $moved ) && isset( $moved['error'] ) ? (string) $moved['error'] : __( 'Görsel yüklenemedi.', 'bilgiport' );

                if (
                        str_contains( $message, 'not permitted' )
                        || str_contains( $message, 'izin' )
                        || str_contains( $message, 'type' )
                        || str_contains( $message, 'tür' )
                ) {
                        $message = __( 'Yalnızca animasyonlu GIF, WebP ve JPEG XL (.jxl / .jpxl) kabul edilir.', 'bilgiport' );
                }

                return new WP_Error(
                        'bilgiport_avatar_rejected',
                        $message,
                        array( 'status' => 400 )
                );
        }

        $check = bilgiport_validate_avatar_file( $moved['file'] );
        if ( is_wp_error( $check ) ) {
                wp_delete_file( $moved['file'] );
                return $check;
        }

        // Ortam kitaplığına ek olarak kaydet (tekrar seçilebilsin).
        $mime = wp_check_filetype( $moved['file'] );
        $attach_id = wp_insert_attachment(
                array(
                        'post_mime_type' => ( $mime['type'] ?? '' ) ?: 'image/webp',
                        'post_title'     => sanitize_file_name( wp_basename( $moved['file'] ) ),
                        'post_status'    => 'inherit',
                ),
                $moved['file']
        );

        if ( is_wp_error( $attach_id ) || ! $attach_id ) {
                // Kitaplık kaydı başarısız olsa bile profil görseli kullanılabilir.
                return bilgiport_save_avatar( 0, $moved['file'], $user_id, $moved['url'] );
        }

        $metadata = wp_generate_attachment_metadata( $attach_id, $moved['file'] );
        if ( ! is_wp_error( $metadata ) && is_array( $metadata ) ) {
                wp_update_attachment_metadata( $attach_id, $metadata );
        }

        return bilgiport_save_avatar( (int) $attach_id, $moved['file'], $user_id, (string) ( $moved['url'] ?? '' ) );
}

/**
 * Profil görselini doğrular: tür + tam 128×128 + animasyonlu GIF.
 *
 * @param string $file Dosya yolu.
 * @return true|WP_Error
 */
function bilgiport_validate_avatar_file( string $file ) {
        $ext = strtolower( (string) pathinfo( $file, PATHINFO_EXTENSION ) );

        $allowed_ext = array( 'gif', 'webp', 'jxl', 'jpxl' );

        if ( ! in_array( $ext, $allowed_ext, true ) ) {
                return new WP_Error(
                        'bilgiport_avatar_type',
                        __( 'Yalnızca animasyonlu GIF, WebP ve JPEG XL (.jxl / .jpxl) kabul edilir.', 'bilgiport' ),
                        array( 'status' => 400 )
                );
        }

        if ( 'gif' === $ext ) {
                $frames = bilgiport_gif_frame_count( $file );

                if ( $frames < 1 ) {
                        return new WP_Error(
                                'bilgiport_avatar_broken',
                                __( 'GIF dosyası bozuk veya okunamıyor.', 'bilgiport' ),
                                array( 'status' => 400 )
                        );
                }

                if ( 1 === $frames ) {
                        return new WP_Error(
                                'bilgiport_avatar_notanimated',
                                __( 'GIF dosyası animasyonlu değil.', 'bilgiport' ),
                                array( 'status' => 400 )
                        );
                }
        }

        $size = bilgiport_image_dimensions( $file, $ext );

        if ( null === $size ) {
                return new WP_Error(
                        'bilgiport_avatar_size_unknown',
                        __( 'Görsel boyutu okunamadı; tam 128×128 px olmalıdır.', 'bilgiport' ),
                        array( 'status' => 400 )
                );
        }

        if ( 128 !== $size[0] || 128 !== $size[1] ) {
                return new WP_Error(
                        'bilgiport_avatar_size',
                        sprintf(
                                /* translators: %1$d: genişlik, %2$d: yükseklik. */
                                __( 'Görsel tam olarak 128×128 px olmalıdır (gelen: %1$d×%2$d px).', 'bilgiport' ),
                                $size[0],
                                $size[1]
                        ),
                        array( 'status' => 400 )
                );
        }

        return true;
}

/**
 * Profil görselini kullanıcı meta alanına kaydeder.
 *
 * @param int    $attach_id Ek ID (0 olabilir).
 * @param string $file      Dosya yolu.
 * @param int    $user_id   Kullanıcı ID.
 * @param string $known_url Bilinen URL (isteğe bağlı).
 * @return WP_REST_Response
 */
function bilgiport_save_avatar( int $attach_id, string $file, int $user_id, string $known_url = '' ): WP_REST_Response {
        $url = $known_url;

        if ( '' === $url && $attach_id > 0 ) {
                $url = (string) wp_get_attachment_url( $attach_id );
        }

        if ( '' === $url ) {
                $uploads = wp_upload_dir();
                $url     = trailingslashit( $uploads['baseurl'] ) . str_replace( wp_normalize_path( trailingslashit( $uploads['basedir'] ) ), '', wp_normalize_path( $file ) );
        }

        if ( $attach_id > 0 ) {
                update_user_meta( $user_id, 'bilgiport_avatar_id', $attach_id );
        } else {
                delete_user_meta( $user_id, 'bilgiport_avatar_id' );
        }

        update_user_meta( $user_id, 'bilgiport_avatar_url', esc_url_raw( $url ) );

        return rest_ensure_response(
                array(
                        'saved' => true,
                        'url'   => esc_url_raw( $url ),
                )
        );
}

/* =========================================================
   Görsel ayrıştırıcılar (GIF kare sayacı, JPEG XL boyut okuyucu)
   ========================================================= */

/**
 * GIF dosyasındaki kare (görsel bloğu) sayısını döndürür.
 *
 * @param string $file Dosya yolu.
 * @return int Kare sayısı (0: okunamadı).
 */
function bilgiport_gif_frame_count( string $file ): int {
        $data = file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- yerel dosya.

        if ( false === $data || strlen( $data ) < 10 || 0 !== strpos( $data, 'GIF8' ) ) {
                return 0;
        }

        $pos    = 6; // Başlık (GIFxxxa) sonrası.
        $screen = unpack( 'C2/v1/Cflags', substr( $data, $pos, 7 ) );
        $pos   += 7;

        if ( false === $screen ) {
                return 0;
        }

        $flags = $screen['flags'];

        if ( ( $flags & 0x80 ) !== 0 ) {
                $pos += 3 * ( 2 ** ( ( $flags & 0x07 ) + 1 ) ); // Global renk tablosu.
        }

        $frames = 0;
        $len    = strlen( $data );

        while ( $pos < $len ) {
                $block = ord( $data[ $pos ] );
                $pos  += 1;

                if ( 0x21 === $block ) { // Uzantı bloğu.
                        if ( $pos >= $len ) {
                                break;
                        }
                        $pos += 1; // Etiket.
                        while ( $pos < $len ) {
                                $size = ord( $data[ $pos ] );
                                $pos += 1;
                                if ( 0 === $size ) {
                                        break;
                                }
                                $pos += $size;
                        }
                } elseif ( 0x2C === $block ) { // Görüntü tanımlayıcı.
                        $frames += 1;
                        if ( $pos + 9 > $len ) {
                                break;
                        }
                        $desc = unpack( 'Cflags', substr( $data, $pos + 8, 1 ) );
                        $pos += 9;

                        if ( $desc && ( $desc['flags'] & 0x80 ) !== 0 ) {
                                $pos += 3 * ( 2 ** ( ( $desc['flags'] & 0x07 ) + 1 ) ); // Yerel renk tablosu.
                        }

                        if ( $pos < $len ) {
                                $pos += 1; // LZW minimum kod boyutu.
                        }

                        while ( $pos < $len ) {
                                $size = ord( $data[ $pos ] );
                                $pos += 1;
                                if ( 0 === $size ) {
                                        break;
                                }
                                $pos += $size;
                        }
                } elseif ( 0x3B === $block ) { // Bitiş.
                        break;
                } else {
                        break; // Bilinmeyen blok — analizi durdur.
                }
        }

        return $frames;
}

/**
 * Görsel boyutlarını okur. GIF/WebP için getimagesize, JPEG XL için özel
 * ayrıştırıcı kullanır.
 *
 * @param string $file Dosya yolu.
 * @param string $ext  Dosya uzantısı.
 * @return array{0:int,1:int}|null
 */
function bilgiport_image_dimensions( string $file, string $ext ): ?array {
        if ( 'jxl' === $ext || 'jpxl' === $ext ) {
                return bilgiport_jxl_dimensions( $file );
        }

        $info = @getimagesize( $file ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged

        if ( ! is_array( $info ) || empty( $info[0] ) || empty( $info[1] ) ) {
                return null;
        }

        return array( (int) $info[0], (int) $info[1] );
}

/**
 * JPEG XL (JXL) dosyasının boyutlarını okur: hem ham bit akışı hem de
 * ISOBMFF kapsayıcı biçimini destekler.
 *
 * @param string $file Dosya yolu.
 * @return array{0:int,1:int}|null
 */
function bilgiport_jxl_dimensions( string $file ): ?array {
        $data = file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- yerel dosya, boyut bilgisi baş bölümdedir.

        if ( false === $data || strlen( $data ) < 24 ) {
                return null;
        }

        $codestream = '';

        // Ham bit akışı imzası: FF 0A.
        if ( 0 === strpos( $data, "\xFF\x0A" ) ) {
                $codestream = $data;
        } elseif ( 12 <= strlen( $data ) && 0 === strpos( $data, pack( 'N', 12 ) . 'JXL ' ) ) {
                // ISOBMFF kapsayıcısı: jxlc / jxlp kutularını gez.
                $pos = 0;
                $len = strlen( $data );

                while ( $pos + 8 <= $len ) {
                        $box_size = unpack( 'N', substr( $data, $pos, 4 ) )[1];
                        $box_type = substr( $data, $pos + 4, 4 );

                        if ( $box_size < 8 ) {
                                return null;
                        }

                        $payload = substr( $data, $pos + 8, $box_size - 8 );

                        if ( 'jxlc' === $box_type ) {
                                $codestream = $payload;
                                break;
                        }

                        if ( 'jxlp' === $box_type ) {
                                // İlk jxlp parçasının ilk 4 baytı dizin numarasıdır.
                                if ( '' === $codestream ) {
                                        $codestream = substr( $payload, 4 );
                                }
                        }

                        $pos += $box_size;
                }
        } else {
                return null;
        }

        if ( strlen( $codestream ) < 4 || 0 !== strpos( $codestream, "\xFF\x0A" ) ) {
                return null;
        }

        // Boyut başlığı bitlerini (LSB-önce) oku; FF 0A imzasından sonra 16 bit atla.
        $offset = 16;
        $bits   = static function ( int $count ) use ( $codestream, &$offset ): ?int {
                $value = 0;
                for ( $i = 0; $i < $count; $i++ ) {
                        $byte_index = intdiv( $offset, 8 );
                        if ( $byte_index >= strlen( $codestream ) ) {
                                return null;
                        }
                        $bit    = ( ord( $codestream[ $byte_index ] ) >> ( $offset % 8 ) ) & 1;
                        $value |= $bit << $i;
                        $offset += 1;
                }
                return $value;
        };

        $small = $bits( 1 );

        if ( null === $small ) {
                return null;
        }

        if ( 1 === $small ) {
                $y = $bits( 5 );
                $x = $bits( 5 );
                if ( null === $y || null === $x ) {
                        return null;
                }
                return array( ( $x + 1 ) * 8, ( $y + 1 ) * 8 );
        }

        $y_div = $bits( 5 );
        $y_lst = $bits( 3 );
        $x_div = $bits( 5 );
        $x_lst = $bits( 3 );

        if ( null === $y_div || null === $y_lst || null === $x_div || null === $x_lst ) {
                return null;
        }

        return array( $x_div * 8 + $x_lst, $y_div * 8 + $y_lst );
}
