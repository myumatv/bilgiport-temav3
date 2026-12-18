<?php
/**
 * Template Name: Video Portalı
 * Description: YouTube tarzı koyu temalı video keşif sayfası.
 *
 * @package BilgiPort
 */

get_header();

$paged = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );

$videos = new WP_Query(
	array(
		'post_type'      => 'bilgiport_video',
		'post_status'    => 'publish',
		'posts_per_page' => 12,
		'paged'          => $paged,
	)
);
?>

<main id="bp-content" class="bp-video-portal">
	<section class="bp-video-hero">
		<div class="bp-video-hero__inner">
			<h1><?php echo bilgiport_icon( 'video', 24 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php the_title(); ?></h1>
			<p><?php esc_html_e( 'İzlemeye hazır videolar — kategori filtreleriyle keşfet. YouTube bağlantıları gizlilik odaklı (youtube-nocookie) olarak gömülür.', 'bilgiport' ); ?></p>
			<div class="bp-video-hero__search"><?php get_search_form(); ?></div>
			<?php echo bilgiport_term_chips( 'bilgiport_video_cat' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	</section>

	<section class="bp-video-grid-wrap">
		<?php if ( $videos->have_posts() ) : ?>
			<div class="bp-video-grid">
				<?php
				while ( $videos->have_posts() ) :
					$videos->the_post();
					echo bilgiport_render_video_card( get_post() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				endwhile;
				wp_reset_postdata();
				?>
			</div>
			<?php bilgiport_pagination( $videos ); ?>
		<?php else : ?>
			<div class="bp-panel bp-empty">
				<?php echo bilgiport_icon( 'video', 40 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<p><?php esc_html_e( 'Henüz video yok. İlk videoyu editörle ekleyin!', 'bilgiport' ); ?></p>
				<a class="bp-btn bp-btn--accent" href="<?php echo esc_url( add_query_arg( 'type', 'video', bilgiport_editor_url() ) ); ?>"><?php esc_html_e( 'Editörde video ekle', 'bilgiport' ); ?></a>
			</div>
		<?php endif; ?>
	</section>
</main>

<?php
get_footer();
