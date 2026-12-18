<?php
/**
 * Template Name: Sosyal Akış
 * Description: Mastodon + X hibrit, salt okunur sosyal akış sayfası.
 *
 * @package BilgiPort
 */

get_header();

$paged = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );

$feed = new WP_Query(
        array(
                'post_type'      => 'bilgiport_status',
                'post_status'    => 'publish',
                'posts_per_page' => 20,
                'paged'          => $paged,
        )
);
?>

<main id="bp-content" class="bp-social-page">
        <?php bilgiport_render_social_section( $feed, (string) get_the_title() ); ?>
</main>

<?php
wp_reset_postdata();
get_footer();
