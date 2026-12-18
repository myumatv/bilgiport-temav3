<?php
/**
 * Üst bilgi (header) şablonu.
 *
 * Bölüme göre (ansiklopedi/arama/video/galeri/sosyal/editör) CSS değişkenleri
 * üzerinden otomatik uyarlanır.
 *
 * @package BilgiPort
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
        <meta charset="<?php bloginfo( 'charset' ); ?>" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#bp-content"><?php esc_html_e( 'İçeriğe atla', 'bilgiport' ); ?></a>

<header class="bp-header" role="banner">
        <div class="bp-header__inner">
                <button type="button" class="bp-nav-toggle" aria-expanded="false" aria-controls="bp-primary-menu">
                        <?php echo bilgiport_icon( 'menu', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        <span class="screen-reader-text"><?php esc_html_e( 'Menüyü aç/kapat', 'bilgiport' ); ?></span>
                </button>

                <a class="bp-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
                        <?php
                        if ( has_custom_logo() ) {
                                the_custom_logo();
                        } else {
                                echo '<span class="bp-brand__mark" aria-hidden="true">' . bilgiport_icon( 'compass', 22 ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                        }
                        ?>
                        <span class="bp-brand__text">
                                <strong><?php bloginfo( 'name' ); ?></strong>
                                <small><?php bloginfo( 'description' ); ?></small>
                        </span>
                </a>

                <nav class="bp-nav" id="bp-primary-menu" aria-label="<?php esc_attr_e( 'Ana menü', 'bilgiport' ); ?>">
                        <?php
                        wp_nav_menu(
                                array(
                                        'theme_location' => 'primary',
                                        'container'      => '',
                                        'menu_class'     => 'bp-nav__list',
                                        'fallback_cb'    => 'bilgiport_nav_fallback',
                                        'depth'          => 2,
                                )
                        );
                        ?>
                </nav>

                <div class="bp-header__actions">
                        <button type="button" class="bp-header__search-toggle" aria-expanded="false">
                                <?php echo bilgiport_icon( 'search', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                <span class="screen-reader-text"><?php esc_html_e( 'Arama formunu aç/kapat', 'bilgiport' ); ?></span>
                        </button>

                        <div class="bp-header__search">
                                <?php get_search_form(); ?>
                        </div>

                        <a class="bp-btn bp-btn--accent bp-btn--editor" href="<?php echo esc_url( bilgiport_editor_url() ); ?>">
                                <?php echo bilgiport_icon( 'edit', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                <span><?php esc_html_e( 'Editör', 'bilgiport' ); ?></span>
                        </a>
                </div>
        </div>

        <?php if ( is_front_page() ) : ?>
                <div class="bp-portal-bar">
                        <nav aria-label="<?php esc_attr_e( 'Portal sayfaları', 'bilgiport' ); ?>">
                                <?php bilgiport_portal_chips( true ); ?>
                        </nav>
                </div>
        <?php endif; ?>
</header>
