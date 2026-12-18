<?php
/**
 * Alt bilgi (footer) şablonu.
 *
 * Otomatik yıl, otomatik site logosu ve otomatik site adı ile tek satırlık
 * yasal satır; bileşen (widget) alanı içermez.
 *
 * @package BilgiPort
 */
?>
<footer class="bp-footer" role="contentinfo">
        <div class="bp-footer__legal">
                <p class="bp-footer__brand">
                        <?php
                        printf(
                                /* translators: %s: yıl. */
                                esc_html__( '© %s', 'bilgiport' ),
                                esc_html( date_i18n( 'Y' ) )
                        );
                        ?>
                        <span class="bp-footer__logo" aria-hidden="true">
                                <?php
                                $logo = '';
                                if ( has_custom_logo() ) {
                                        ob_start();
                                        the_custom_logo();
                                        $logo = (string) ob_get_clean();
                                } elseif ( has_site_icon() ) {
                                        $logo = sprintf(
                                                '<img src="%1$s" width="22" height="22" alt="" />',
                                                esc_url( get_site_icon_url() )
                                        );
                                } else {
                                        $logo = bilgiport_icon( 'compass', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                                }

                                echo $logo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- yukarıda kaçışlanmıştır.
                                ?>
                        </span>
                        <span class="bp-footer__sep" aria-hidden="true">-</span>
                        <strong class="bp-footer__site"><?php bloginfo( 'name' ); ?></strong>
                        <span class="bp-footer__dot" aria-hidden="true">·</span>
                        <span><?php esc_html_e( 'Tüm Hakları Saklıdır.', 'bilgiport' ); ?></span>
                </p>
        </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
