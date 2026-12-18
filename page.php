<?php
/**
 * Sayfa şablonu (portallar dışındaki statik sayfalar).
 *
 * @package BilgiPort
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<main id="bp-content" class="bp-page">
		<?php echo bilgiport_breadcrumb(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

		<article <?php post_class( 'bp-page__wrap' ); ?>>
			<header class="bp-page__head">
				<h1><?php the_title(); ?></h1>
				<?php echo bilgiport_entry_meta(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</header>

			<div class="bp-page__body bp-prose">
				<?php the_content(); ?>
			</div>
		</article>

		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
		?>
	</main>
	<?php
endwhile;

get_footer();
