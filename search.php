<?php
/**
 * Arama sonuçları: Brave Search tarzı, sade ve gizlilik odaklı.
 *
 * @package BilgiPort
 */

get_header();

$search_query = get_search_query();
?>

<main id="bp-content" class="bp-search-page">

	<?php if ( '' === $search_query ) : ?>
		<section class="bp-search-hero">
			<h1 class="bp-search-hero__logo"><?php bloginfo( 'name' ); ?></h1>
			<p class="bp-search-hero__tag">
				<?php echo bilgiport_icon( 'search', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php esc_html_e( 'Gizliliğe saygılı arama — izleme yok, profil yok, reklam yok.', 'bilgiport' ); ?>
			</p>
			<div class="bp-search-hero__form"><?php get_search_form(); ?></div>
			<?php echo bilgiport_portal_chips( false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</section>

	<?php else : ?>
		<div class="bp-search-results">
			<header class="bp-search-results__head">
				<div class="bp-search-results__form"><?php get_search_form(); ?></div>
				<p class="bp-search-results__count">
					<?php
					global $wp_query;
					printf(
						/* translators: %s: sonuç sayısı. */
						esc_html__( '%s sonuç bulundu', 'bilgiport' ),
						'<strong>' . esc_html( number_format_i18n( (int) $wp_query->found_posts ) ) . '</strong>'
					);
					?>
				</p>
			</header>

			<div class="bp-search-results__body">
				<?php if ( have_posts() ) : ?>
					<ol class="bp-search-list">
						<?php
						while ( have_posts() ) :
							the_post();
							$post      = get_post();
							$kind      = bilgiport_post_kind( $post );
							$cats      = get_the_category( $post->ID );
							$excerpt   = get_the_excerpt( $post );
							?>
							<li class="bp-search-item">
								<div class="bp-search-item__crumb">
									<span class="bp-search-badge bp-search-badge--<?php echo esc_attr( $kind['key'] ); ?>"><?php echo esc_html( $kind['label'] ); ?></span>
									<span><?php bloginfo( 'name' ); ?></span>
									<?php if ( ! empty( $cats ) && ! is_wp_error( $cats ) ) : ?>
										<span aria-hidden="true">›</span>
										<span><?php echo esc_html( $cats[0]->name ); ?></span>
									<?php endif; ?>
								</div>
								<h2 class="bp-search-item__title">
									<a href="<?php the_permalink(); ?>"><?php echo bilgiport_highlight_query( esc_html( get_the_title() ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
								</h2>
								<p class="bp-search-item__snippet"><?php echo bilgiport_highlight_query( esc_html( $excerpt ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
								<div class="bp-search-item__meta">
									<span><?php echo esc_html( get_the_date() ); ?></span>
									<span aria-hidden="true">·</span>
									<span><?php echo esc_html( get_the_author_meta( 'display_name', $post->post_author ) ); ?></span>
								</div>
							</li>
						<?php endwhile; ?>
					</ol>
					<?php bilgiport_pagination(); ?>
				<?php else : ?>
					<div class="bp-panel bp-empty">
						<?php echo bilgiport_icon( 'search', 40 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<h2><?php esc_html_e( 'Sonuç bulunamadı', 'bilgiport' ); ?></h2>
						<p><?php esc_html_e( 'Farklı anahtar kelimeler deneyin veya portallara göz atın.', 'bilgiport' ); ?></p>
						<a class="bp-btn bp-btn--accent" href="<?php echo esc_url( bilgiport_random_url() ); ?>"><?php esc_html_e( 'Rastgele madde', 'bilgiport' ); ?></a>
					</div>
				<?php endif; ?>

				<aside class="bp-search-side">
					<section class="bp-panel">
						<h2><?php echo bilgiport_icon( 'tag', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( 'İlgili etiketler', 'bilgiport' ); ?></h2>
						<?php
						$tags = get_tags( array( 'number' => 12, 'orderby' => 'count', 'order' => 'DESC' ) );
						if ( $tags ) {
							echo '<div class="bp-chips">';
							foreach ( $tags as $tag ) {
								printf(
									'<a class="bp-chip" href="%1$s">%2$s</a>',
									esc_url( get_tag_link( $tag ) ),
									esc_html( $tag->name )
								);
							}
							echo '</div>';
						} else {
							echo '<p class="bp-empty-note">' . esc_html__( 'Etiket yok.', 'bilgiport' ) . '</p>';
						}
						?>
					</section>

					<section class="bp-panel">
						<h2><?php echo bilgiport_icon( 'compass', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( 'Portallar', 'bilgiport' ); ?></h2>
						<?php bilgiport_portal_chips( true ); ?>
					</section>
				</aside>
			</div>
		</div>
	<?php endif; ?>
</main>

<?php
get_footer();
