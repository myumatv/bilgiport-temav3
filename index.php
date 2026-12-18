<?php
/**
 * Genel liste şablonu (yedek): son maddeler.
 *
 * @package BilgiPort
 */

get_header();
?>

<main id="bp-content" class="bp-listing">
	<header class="bp-listing__head">
		<h1><?php echo bilgiport_icon( 'file', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( 'Son maddeler', 'bilgiport' ); ?></h1>
		<p class="bp-listing__sub"><?php esc_html_e( 'Ansiklopedideki en güncel katkılar.', 'bilgiport' ); ?></p>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="bp-panel bp-rows">
			<?php
			while ( have_posts() ) :
				the_post();
				echo bilgiport_render_article_row( get_post() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			endwhile;
			?>
		</div>
		<?php bilgiport_pagination(); ?>
	<?php else : ?>
		<div class="bp-panel bp-empty">
			<?php echo bilgiport_icon( 'file', 40 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<p><?php esc_html_e( 'Henüz içerik yok.', 'bilgiport' ); ?></p>
			<a class="bp-btn bp-btn--accent" href="<?php echo esc_url( bilgiport_portal_url( 'editor' ) ); ?>"><?php esc_html_e( 'Editörde ilk maddeyi yaz', 'bilgiport' ); ?></a>
		</div>
	<?php endif; ?>
</main>

<?php
get_footer();
