<?php
/**
 * Rastgele madde yönlendirmesi (Wikipedia "rastgele madde" davranışı).
 *
 * @package BilgiPort
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ?bilgiport_random=1 isteğini rastgele bir maddeye yönlendirir.
 * Salt okunur, durum değiştirmeyen bir istektir; nonce gerekmez.
 */
function bilgiport_random_redirect(): void {
	if ( ! isset( $_GET['bilgiport_random'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}

	$query = new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => 1,
			'orderby'             => 'rand',
			'no_found_rows'       => true,
			'ignore_sticky_posts' => true,
		)
	);

	if ( $query->have_posts() ) {
		wp_safe_redirect( get_permalink( $query->posts[0] ) );
		exit;
	}
}
add_action( 'template_redirect', 'bilgiport_random_redirect', 1 );
