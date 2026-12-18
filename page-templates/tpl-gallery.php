<?php
/**
 * Template Name: Fotoğraf Galerisi
 * Description: Pixabay tarzı mozaik galeri sayfası, lightbox ve indirme destekli.
 *
 * @package BilgiPort
 */

get_header();

$paged = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );

$photos = new WP_Query(
	array(
		'post_type'      => 'bilgiport_photo',
		'post_status'    => 'publish',
		'posts_per_page' => 24,
		'paged'          => $paged,
	)
);
?>

<main id="bp-content" class="bp-gallery-page">
	<section class="bp-gallery-hero">
		<div class="bp-gallery-hero__inner">
			<h1><?php echo bilgiport_icon( 'camera', 24 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php the_title(); ?></h1>
			<p><?php esc_html_e( 'Serbest lisanslı fotoğraflar — küçükten büyüğe kes, sitende ve projelerinde kullan.', 'bilgiport' ); ?></p>
			<div class="bp-gallery-hero__search"><?php get_search_form(); ?></div>
			<?php echo bilgiport_term_chips( 'bilgiport_photo_cat' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	</section>

	<section class="bp-gallery-grid-wrap">
		<?php if ( $photos->have_posts() ) : ?>
			<div class="bp-masonry">
				<?php
				while ( $photos->have_posts() ) :
					$photos->the_post();
					echo bilgiport_render_photo_card( get_post() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				endwhile;
				wp_reset_postdata();
				?>
			</div>
			<?php bilgiport_pagination( $photos ); ?>
		<?php else : ?>
			<div class="bp-panel bp-empty">
				<?php echo bilgiport_icon( 'camera', 40 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<p><?php esc_html_e( 'Galeri henüz boş. İlk fotoğrafı editörle ekleyin!', 'bilgiport' ); ?></p>
				<a class="bp-btn bp-btn--accent" href="<?php echo esc_url( add_query_arg( 'type', 'photo', bilgiport_editor_url() ) ); ?>"><?php esc_html_e( 'Editörde fotoğraf ekle', 'bilgiport' ); ?></a>
			</div>
		<?php endif; ?>
	</section>
</main>

<dialog class="bp-lightbox" id="bpLightbox" aria-label="<?php esc_attr_e( 'Görsel önizleme', 'bilgiport' ); ?>">
	<button type="button" class="bp-lightbox__close" data-lightbox-close aria-label="<?php esc_attr_e( 'Kapat', 'bilgiport' ); ?>">
		<?php echo bilgiport_icon( 'close', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</button>
	<figure>
		<img id="bpLightboxImg" src="" alt="" />
		<figcaption>
			<strong id="bpLightboxTitle"></strong>
			<span id="bpLightboxMeta"></span>
			<a id="bpLightboxDownload" class="bp-btn bp-btn--accent bp-btn--small" download>
				<?php echo bilgiport_icon( 'download', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php esc_html_e( 'İndir', 'bilgiport' ); ?>
			</a>
		</figcaption>
	</figure>
</dialog>

<?php
get_footer();
