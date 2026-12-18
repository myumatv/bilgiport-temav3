<?php
/**
 * 404 şablonu: madde bulunamadı.
 *
 * @package BilgiPort
 */

get_header();
?>

<main id="bp-content" class="bp-notfound">
	<section class="bp-panel bp-empty">
		<h1><?php echo bilgiport_icon( 'search', 40 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( '404 — Madde bulunamadı', 'bilgiport' ); ?></h1>
		<p><?php esc_html_e( 'Aradığınız sayfa taşınmış, silinmiş ya da hiç var olmamış olabilir.', 'bilgiport' ); ?></p>

		<div class="bp-notfound__search"><?php get_search_form(); ?></div>

		<div class="bp-notfound__actions">
			<a class="bp-btn bp-btn--accent" href="<?php echo esc_url( bilgiport_random_url() ); ?>">
				<?php echo bilgiport_icon( 'refresh', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php esc_html_e( 'Rastgele madde', 'bilgiport' ); ?>
			</a>
			<a class="bp-btn bp-btn--ghost" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php echo bilgiport_icon( 'home', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php esc_html_e( 'Ana sayfaya dön', 'bilgiport' ); ?>
			</a>
		</div>

		<?php echo bilgiport_portal_chips( false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</section>
</main>

<?php
get_footer();
