<?php
/**
 * Arama formu (Brave tarzı hap form) + canlı arama sonuçları paneli.
 *
 * @package BilgiPort
 */
?>
<form role="search" method="get" class="bp-searchform" action="<?php echo esc_url( home_url( '/' ) ); ?>">
        <input
                type="search"
                class="bp-searchform__input"
                name="s"
                value="<?php echo esc_attr( get_search_query() ); ?>"
                placeholder="<?php esc_attr_e( 'BilgiPort’ta ara…', 'bilgiport' ); ?>"
                aria-label="<?php esc_attr_e( 'Arama', 'bilgiport' ); ?>"
                autocomplete="off"
        />
        <button type="submit" class="bp-searchform__btn" aria-label="<?php esc_attr_e( 'Ara', 'bilgiport' ); ?>">
                <?php echo bilgiport_icon( 'search', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
        </button>
</form>
<div class="bp-livesearch" hidden>
        <ul class="bp-livesearch__list" role="listbox" aria-label="<?php esc_attr_e( 'Canlı arama önerileri', 'bilgiport' ); ?>"></ul>
        <a class="bp-livesearch__all" href="#"></a>
</div>
