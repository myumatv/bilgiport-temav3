<?php
/**
 * Özel içerik tipleri ve taksonomiler: Video, Fotoğraf ve Sosyal gönderisi.
 *
 * @package BilgiPort
 */

if ( ! defined( 'ABSPATH' ) ) {
        exit;
}

/**
 * Özel içerik tiplerini ve taksonomileri kaydeder.
 */
function bilgiport_register_post_types(): void {

        // ---- Video (YouTube tarzı portal) ----
        register_post_type(
                'bilgiport_video',
                array(
                        'labels'          => array(
                                'name'               => __( 'Videolar', 'bilgiport' ),
                                'singular_name'      => __( 'Video', 'bilgiport' ),
                                'add_new'            => __( 'Yeni video', 'bilgiport' ),
                                'add_new_item'       => __( 'Yeni video ekle', 'bilgiport' ),
                                'edit_item'          => __( 'Videoyu düzenle', 'bilgiport' ),
                                'new_item'           => __( 'Yeni video', 'bilgiport' ),
                                'view_item'          => __( 'Videoyu görüntüle', 'bilgiport' ),
                                'search_items'       => __( 'Video ara', 'bilgiport' ),
                                'not_found'          => __( 'Video bulunamadı.', 'bilgiport' ),
                                'not_found_in_trash' => __( 'Çöpte video yok.', 'bilgiport' ),
                                'menu_name'          => __( 'Videolar', 'bilgiport' ),
                        ),
                        'public'          => true,
                        'has_archive'     => true,
                        'rewrite'         => array(
                                'slug'       => 'video',
                                'with_front' => false,
                        ),
                        'menu_icon'       => 'dashicons-video-alt3',
                        'menu_position'   => 21,
                        'supports'        => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
                        'show_in_rest'    => true,
                        'capability_type' => 'post',
                        'map_meta_cap'    => true,
                )
        );

        register_taxonomy(
                'bilgiport_video_cat',
                'bilgiport_video',
                array(
                        'labels'            => array(
                                'name'          => __( 'Video kategorileri', 'bilgiport' ),
                                'singular_name' => __( 'Video kategorisi', 'bilgiport' ),
                                'menu_name'     => __( 'Video Kategorileri', 'bilgiport' ),
                        ),
                        'hierarchical'      => true,
                        'show_in_rest'      => true,
                        'show_admin_column' => true,
                        'rewrite'           => array(
                                'slug'       => 'video/kategori',
                                'with_front' => false,
                        ),
                )
        );

        // ---- Fotoğraf (Pixabay tarzı galeri) ----
        register_post_type(
                'bilgiport_photo',
                array(
                        'labels'          => array(
                                'name'               => __( 'Fotoğraflar', 'bilgiport' ),
                                'singular_name'      => __( 'Fotoğraf', 'bilgiport' ),
                                'add_new'            => __( 'Yeni fotoğraf', 'bilgiport' ),
                                'add_new_item'       => __( 'Yeni fotoğraf ekle', 'bilgiport' ),
                                'edit_item'          => __( 'Fotoğrafı düzenle', 'bilgiport' ),
                                'new_item'           => __( 'Yeni fotoğraf', 'bilgiport' ),
                                'view_item'          => __( 'Fotoğrafı görüntüle', 'bilgiport' ),
                                'search_items'       => __( 'Fotoğraf ara', 'bilgiport' ),
                                'not_found'          => __( 'Fotoğraf bulunamadı.', 'bilgiport' ),
                                'not_found_in_trash' => __( 'Çöpte fotoğraf yok.', 'bilgiport' ),
                                'menu_name'          => __( 'Fotoğraflar', 'bilgiport' ),
                        ),
                        'public'          => true,
                        'has_archive'     => true,
                        'rewrite'         => array(
                                'slug'       => 'foto',
                                'with_front' => false,
                        ),
                        'menu_icon'       => 'dashicons-format-gallery',
                        'menu_position'   => 22,
                        'supports'        => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
                        'show_in_rest'    => true,
                        'capability_type' => 'post',
                        'map_meta_cap'    => true,
                )
        );

        register_taxonomy(
                'bilgiport_photo_cat',
                'bilgiport_photo',
                array(
                        'labels'            => array(
                                'name'          => __( 'Foto kategorileri', 'bilgiport' ),
                                'singular_name' => __( 'Foto kategorisi', 'bilgiport' ),
                                'menu_name'     => __( 'Foto Kategorileri', 'bilgiport' ),
                        ),
                        'hierarchical'      => true,
                        'show_in_rest'      => true,
                        'show_admin_column' => true,
                        'rewrite'           => array(
                                'slug'       => 'foto/kategori',
                                'with_front' => false,
                        ),
                )
        );

        // ---- Sosyal gönderisi (Mastodon + X hibrit, salt okunur akış) ----
        register_post_type(
                'bilgiport_status',
                array(
                        'labels'          => array(
                                'name'               => __( 'Sosyal', 'bilgiport' ),
                                'singular_name'      => __( 'Gönderi', 'bilgiport' ),
                                'add_new'            => __( 'Yeni gönderi', 'bilgiport' ),
                                'add_new_item'       => __( 'Yeni gönderi ekle', 'bilgiport' ),
                                'edit_item'          => __( 'Gönderiyi düzenle', 'bilgiport' ),
                                'new_item'           => __( 'Yeni gönderi', 'bilgiport' ),
                                'view_item'          => __( 'Gönderiyi görüntüle', 'bilgiport' ),
                                'search_items'       => __( 'Gönderi ara', 'bilgiport' ),
                                'not_found'          => __( 'Gönderi bulunamadı.', 'bilgiport' ),
                                'not_found_in_trash' => __( 'Çöpte gönderi yok.', 'bilgiport' ),
                                'menu_name'          => __( 'Sosyal', 'bilgiport' ),
                                'all_items'          => __( 'Tüm gönderiler', 'bilgiport' ),
                        ),
                        'public'          => true,
                        'has_archive'     => true,
                        'rewrite'         => array(
                                'slug'       => 'sosyal',
                                'with_front' => false,
                        ),
                        'menu_icon'       => 'dashicons-format-status',
                        'menu_position'   => 23,
                        'supports'        => array( 'title', 'editor', 'thumbnail' ),
                        'show_in_rest'    => true,
                        'capability_type' => 'post',
                        'map_meta_cap'    => true,
                )
        );

        register_taxonomy(
                'bilgiport_status_tag',
                'bilgiport_status',
                array(
                        'labels'            => array(
                                'name'          => __( 'Hashtag etiketleri', 'bilgiport' ),
                                'singular_name' => __( 'Hashtag etiketi', 'bilgiport' ),
                                'menu_name'     => __( 'Hashtag Etiketleri', 'bilgiport' ),
                        ),
                        'hierarchical'      => false,
                        'show_in_rest'      => true,
                        'show_admin_column' => true,
                        'rewrite'           => array(
                                'slug'       => 'sosyal/etiket',
                                'with_front' => false,
                        ),
                )
        );

        // ---- Meta alanları ----
        register_post_meta(
                'bilgiport_video',
                '_bilgiport_video_url',
                array(
                        'show_in_rest'  => false,
                        'single'        => true,
                        'type'          => 'string',
                        'auth_callback' => static function (): bool {
                                return current_user_can( 'edit_posts' );
                        },
                )
        );

        register_post_meta(
                'bilgiport_video',
                '_bilgiport_views',
                array(
                        'show_in_rest'  => false,
                        'single'        => true,
                        'type'          => 'integer',
                        'default'       => 0,
                        'auth_callback' => static function (): bool {
                                return current_user_can( 'edit_posts' );
                        },
                )
        );

        register_post_meta(
                'bilgiport_photo',
                '_bilgiport_license',
                array(
                        'show_in_rest'  => false,
                        'single'        => true,
                        'type'          => 'string',
                        'auth_callback' => static function (): bool {
                                return current_user_can( 'edit_posts' );
                        },
                )
        );
}
add_action( 'init', 'bilgiport_register_post_types' );
