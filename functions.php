<?php
/**
 * BilgiPort tema fonksiyonları ve tanımlamaları.
 *
 * Wikipedia/Grokipedia esintili ansiklopedi, Brave tarzı arama, YouTube tarzı
 * video, Pixabay tarzı galeri ve Mastodon+X hibrit sosyal akış tek temada.
 *
 * @package BilgiPort
 * @license GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
        exit; // Doğrudan erişim engellendi.
}

define( 'BILGIPORT_VERSION', '1.1.0' );
define( 'BILGIPORT_DIR', get_template_directory() );
define( 'BILGIPORT_URI', get_template_directory_uri() );

require BILGIPORT_DIR . '/inc/setup.php';
require BILGIPORT_DIR . '/inc/post-types.php';
require BILGIPORT_DIR . '/inc/template-tags.php';
require BILGIPORT_DIR . '/inc/customizer.php';
require BILGIPORT_DIR . '/inc/rest-api.php';
require BILGIPORT_DIR . '/inc/random-article.php';
require BILGIPORT_DIR . '/inc/profile.php';
require BILGIPORT_DIR . '/inc/uma-panel.php';
