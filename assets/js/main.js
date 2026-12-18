/**
 * BilgiPort — ön yüz davranışları.
 * Mobil menü, içindekiler, lightbox, bağlantı kopyalama, menü kapanışları.
 *
 * @package BilgiPort
 * @license GPL-2.0-or-later
 */
( function () {
        'use strict';

        /* ---------- Kısa yardımcılar ---------- */

        function qs( sel, scope ) {
                return ( scope || document ).querySelector( sel );
        }

        function qsa( sel, scope ) {
                return Array.prototype.slice.call( ( scope || document ).querySelectorAll( sel ) );
        }

        function toast( message ) {
                var el = document.createElement( 'div' );
                el.className = 'bp-toast';
                el.setAttribute( 'role', 'status' );
                el.textContent = message;
                document.body.appendChild( el );
                requestAnimationFrame( function () {
                        el.classList.add( 'is-visible' );
                } );
                window.setTimeout( function () {
                        el.classList.remove( 'is-visible' );
                        window.setTimeout( function () {
                                el.remove();
                        }, 300 );
                }, 2200 );
        }

        window.bilgiportToast = toast;

        /* ---------- Mobil menü ---------- */

        function initNavToggle() {
                var toggle = qs( '.bp-nav-toggle' );
                var nav = qs( '#bp-primary-menu' );
                if ( ! toggle || ! nav ) {
                        return;
                }

                toggle.addEventListener( 'click', function () {
                        var open = nav.classList.toggle( 'is-open' );
                        toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
                } );

                document.addEventListener( 'click', function ( e ) {
                        if (
                                nav.classList.contains( 'is-open' ) &&
                                ! nav.contains( e.target ) &&
                                ! toggle.contains( e.target )
                        ) {
                                nav.classList.remove( 'is-open' );
                                toggle.setAttribute( 'aria-expanded', 'false' );
                        }
                } );

                document.addEventListener( 'keydown', function ( e ) {
                        if ( 'Escape' === e.key && nav.classList.contains( 'is-open' ) ) {
                                nav.classList.remove( 'is-open' );
                                toggle.setAttribute( 'aria-expanded', 'false' );
                        }
                } );
        }

        /* ---------- Mobil arama ---------- */

        function initSearchToggle() {
                var toggle = qs( '.bp-header__search-toggle' );
                var box = qs( '.bp-header__search' );
                if ( ! toggle || ! box ) {
                        return;
                }

                toggle.addEventListener( 'click', function () {
                        var open = box.classList.toggle( 'is-open' );
                        toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
                        if ( open ) {
                                var input = qs( 'input[type="search"]', box );
                                if ( input ) {
                                        input.focus();
                                }
                        }
                } );

                document.addEventListener( 'click', function ( e ) {
                        if (
                                box.classList.contains( 'is-open' ) &&
                                ! box.contains( e.target ) &&
                                ! toggle.contains( e.target )
                        ) {
                                box.classList.remove( 'is-open' );
                                toggle.setAttribute( 'aria-expanded', 'false' );
                        }
                } );
        }

        /* ---------- Menü (details) kapanışları ---------- */

        function initMenuClose() {
                document.addEventListener( 'click', function ( e ) {
                        qsa( 'details.bp-menu[open]' ).forEach( function ( menu ) {
                                if ( ! menu.contains( e.target ) ) {
                                        menu.removeAttribute( 'open' );
                                }
                        } );
                } );

                document.addEventListener( 'keydown', function ( e ) {
                        if ( 'Escape' === e.key ) {
                                qsa( 'details.bp-menu[open]' ).forEach( function ( menu ) {
                                        menu.removeAttribute( 'open' );
                                } );
                        }
                } );
        }

        /* ---------- İçindekiler tablosu (Wikipedia tarzı) ---------- */

        function slugify( text, used ) {
                var base = text
                        .toLowerCase()
                        .replace( /[^\w\u00c0-\u024f\s-]/g, '' )
                        .trim()
                        .replace( /\s+/g, '-' )
                        .slice( 0, 60 );
                var slug = base || 'bolum';
                var n = 2;
                while ( used[ slug ] ) {
                        slug = base + '-' + n;
                        n += 1;
                }
                used[ slug ] = true;
                return slug;
        }

        function initToc() {
                var body = qs( '#bp-article-body' );
                var toc = qs( '#bp-toc' );
                var list = qs( '#bp-toc-list' );

                if ( ! body || ! toc || ! list ) {
                        return;
                }

                var headings = qsa( 'h2, h3', body );
                if ( headings.length < 2 ) {
                        return;
                }

                var used = {};
                var html = '';
                headings.forEach( function ( h ) {
                        if ( ! h.id ) {
                                h.id = slugify( h.textContent || 'bolum', used );
                        }
                        html += '<li class="bp-toc__' + h.tagName.toLowerCase() + '"><a href="#' + h.id + '">' + h.textContent + '</a></li>';
                } );

                list.innerHTML = html;
                toc.hidden = false;
        }

        /* ---------- Lightbox ---------- */

        function openLightbox( card ) {
                var dialog = qs( '#bpLightbox' );
                if ( ! dialog || typeof dialog.showModal !== 'function' ) {
                        return;
                }

                var img = qs( '#bpLightboxImg', dialog );
                var title = qs( '#bpLightboxTitle', dialog );
                var meta = qs( '#bpLightboxMeta', dialog );
                var download = qs( '#bpLightboxDownload', dialog );

                img.src = card.getAttribute( 'data-full' ) || '';
                img.alt = card.getAttribute( 'data-title' ) || '';
                title.textContent = card.getAttribute( 'data-title' ) || '';
                meta.textContent = card.getAttribute( 'data-meta' ) || '';
                download.href = card.getAttribute( 'data-download' ) || img.src;

                dialog.showModal();
        }

        function initLightbox() {
                qsa( '.bp-photo-card' ).forEach( function ( card ) {
                        card.addEventListener( 'click', function () {
                                openLightbox( card );
                        } );

                        card.addEventListener( 'keydown', function ( e ) {
                                if ( 'Enter' === e.key || ' ' === e.key ) {
                                        e.preventDefault();
                                        openLightbox( card );
                                }
                        } );
                } );

                qsa( '[data-lightbox-close]' ).forEach( function ( btn ) {
                        btn.addEventListener( 'click', function () {
                                var dialog = btn.closest( 'dialog' );
                                if ( dialog ) {
                                        dialog.close();
                                }
                        } );
                } );

                var dialog = qs( '#bpLightbox' );
                if ( dialog ) {
                        dialog.addEventListener( 'click', function ( e ) {
                                if ( e.target === dialog ) {
                                        dialog.close();
                                }
                        } );
                }
        }

        /* ---------- Bağlantı kopyalama ---------- */

        function toastData() {
                return ( window.bilgiportData && window.bilgiportData.i18n ) || {};
        }

        function copyText( text ) {
                var i18n = toastData();
                if ( navigator.clipboard && navigator.clipboard.writeText ) {
                        navigator.clipboard.writeText( text ).then( function () {
                                toast( i18n.copied || 'Bağlantı kopyalandı' );
                        }, function () {
                                fallbackCopy( text );
                        } );
                } else {
                        fallbackCopy( text );
                }
        }

        function fallbackCopy( text ) {
                var i18n = toastData();
                var ta = document.createElement( 'textarea' );
                ta.value = text;
                ta.style.position = 'fixed';
                ta.style.opacity = '0';
                document.body.appendChild( ta );
                ta.select();
                try {
                        document.execCommand( 'copy' );
                        toast( i18n.copied || 'Bağlantı kopyalandı' );
                } catch ( err ) {
                        toast( i18n.copyFailed || 'Kopyalanamadı' );
                }
                ta.remove();
        }

        function initCopyButtons() {
                document.addEventListener( 'click', function ( e ) {
                        var btn = e.target.closest( '[data-copy]' );
                        if ( btn ) {
                                e.preventDefault();
                                copyText( btn.getAttribute( 'data-copy' ) );
                        }
                } );
        }

        /* ---------- Canlı arama (REST) ---------- */

        function initLiveSearch() {
                if ( ! window.bilgiportData || ! window.bilgiportData.liveSearch ) {
                        return;
                }

                var conf = window.bilgiportData;
                var i18n = conf.i18n || {};

                qsa( '.bp-searchform' ).forEach( function ( form ) {
                        var input = form.querySelector( 'input[type="search"]' );
                        var panel = form.nextElementSibling;

                        if ( ! input || ! panel || ! panel.classList.contains( 'bp-livesearch' ) ) {
                                return;
                        }

                        var list = panel.querySelector( '.bp-livesearch__list' );
                        var all = panel.querySelector( '.bp-livesearch__all' );
                        var items = [];
                        var active = -1;
                        var timer = null;
                        var controller = null;

                        function closePanel() {
                                panel.hidden = true;
                                panel.classList.remove( 'is-open' );
                                active = -1;
                        }

                        function render( results ) {
                                items = results;
                                active = -1;
                                list.innerHTML = '';

                                if ( ! results.length ) {
                                        list.innerHTML = '<li class="bp-livesearch__empty">' + ( i18n.noResults || 'Sonuç bulunamadı' ) + '</li>';
                                } else {
                                        results.forEach( function ( item, index ) {
                                                var li = document.createElement( 'li' );
                                                li.setAttribute( 'role', 'option' );
                                                li.innerHTML = '<a class="bp-livesearch__item" href="' + item.url + '">' +
                                                        ( item.thumb ? '<span class="bp-livesearch__thumb"><img src="' + item.thumb + '" alt="" loading="lazy" /></span>' : '<span class="bp-livesearch__thumb bp-livesearch__thumb--ph"></span>' ) +
                                                        '<span class="bp-livesearch__body"><span class="bp-livesearch__title">' + escapeHtml( item.title ) + '</span>' +
                                                        '<span class="bp-livesearch__meta">' + escapeHtml( item.kindLabel || '' ) + ( item.date ? ' · ' + escapeHtml( item.date ) : '' ) + '</span></span></a>';
                                                li.addEventListener( 'mousedown', function ( e ) {
                                                        e.preventDefault();
                                                        window.location.href = item.url;
                                                } );
                                                list.appendChild( li );
                                                void index;
                                        } );
                                }

                                all.textContent = ( i18n.viewAll || 'Tüm sonuçları gör' ) + ' “' + input.value.trim() + '” →';
                                all.href = conf.searchPage + '?s=' + encodeURIComponent( input.value.trim() );

                                panel.hidden = false;
                                panel.classList.add( 'is-open' );
                        }

                        function showLoading() {
                                panel.hidden = false;
                                panel.classList.add( 'is-open' );
                                list.innerHTML = '<li class="bp-livesearch__empty">' + ( i18n.searching || 'Aranıyor…' ) + '</li>';
                                all.href = conf.searchPage + '?s=' + encodeURIComponent( input.value.trim() );
                                all.textContent = '';
                        }

                        function markActive() {
                                Array.prototype.forEach.call( list.querySelectorAll( '.bp-livesearch__item' ), function ( el, index ) {
                                        el.classList.toggle( 'is-active', index === active );
                                } );
                        }

                        function search() {
                                var term = input.value.trim();

                                if ( term.length < 2 ) {
                                        closePanel();
                                        return;
                                }

                                showLoading();

                                if ( controller ) {
                                        controller.abort();
                                }
                                controller = new AbortController();

                                window.fetch( conf.searchUrl + '?s=' + encodeURIComponent( term ) + '&limit=6', {
                                        headers: { 'Accept': 'application/json' },
                                        signal: controller.signal
                                } )
                                        .then( function ( res ) {
                                                return res.json();
                                        } )
                                        .then( function ( data ) {
                                                if ( input.value.trim() !== term ) {
                                                        return;
                                                }
                                                render( ( data && data.items ) || [] );
                                        } )
                                        .catch( function ( err ) {
                                                if ( err && 'AbortError' === err.name ) {
                                                        return;
                                                }
                                                list.innerHTML = '<li class="bp-livesearch__empty">' + ( i18n.noResults || 'Sonuç bulunamadı' ) + '</li>';
                                        } );
                        }

                        input.addEventListener( 'input', function () {
                                window.clearTimeout( timer );
                                timer = window.setTimeout( search, 250 );
                        } );

                        input.addEventListener( 'keydown', function ( e ) {
                                if ( 'Escape' === e.key ) {
                                        closePanel();
                                        return;
                                }

                                if ( ! panel.hidden ) {
                                        if ( 'ArrowDown' === e.key ) {
                                                e.preventDefault();
                                                active = Math.min( active + 1, items.length - 1 );
                                                markActive();
                                        } else if ( 'ArrowUp' === e.key ) {
                                                e.preventDefault();
                                                active = Math.max( active - 1, 0 );
                                                markActive();
                                        } else if ( 'Enter' === e.key && active >= 0 && items[ active ] ) {
                                                e.preventDefault();
                                                window.location.href = items[ active ].url;
                                        }
                                }
                        } );

                        form.addEventListener( 'submit', function () {
                                window.clearTimeout( timer );
                        } );

                        document.addEventListener( 'click', function ( e ) {
                                if ( ! form.contains( e.target ) && ! panel.contains( e.target ) ) {
                                        closePanel();
                                }
                        } );
                } );
        }

        /* ---------- Yazar hover kartı (dokunma desteği) ---------- */

        function initAuthorCards() {
                if ( ! window.bilgiportData || ! window.bilgiportData.authorCard ) {
                        return;
                }

                document.addEventListener( 'click', function ( e ) {
                        var chip = e.target.closest( '[data-bp-author]' );

                        qsa( '[data-bp-author].is-open' ).forEach( function ( open ) {
                                if ( ! chip || open !== chip ) {
                                        open.classList.remove( 'is-open' );
                                }
                        } );

                        if ( chip ) {
                                e.preventDefault();
                                chip.classList.toggle( 'is-open' );
                        }
                } );

                document.addEventListener( 'keydown', function ( e ) {
                        if ( 'Escape' === e.key ) {
                                qsa( '[data-bp-author].is-open' ).forEach( function ( open ) {
                                        open.classList.remove( 'is-open' );
                                } );
                        }
                } );
        }

        function escapeHtml( text ) {
                return String( text || '' )
                        .replace( /&/g, '&amp;' )
                        .replace( /</g, '&lt;' )
                        .replace( />/g, '&gt;' )
                        .replace( /"/g, '&quot;' );
        }

        /* ---------- Başlat ---------- */

        initNavToggle();
        initSearchToggle();
        initMenuClose();
        initToc();
        initLightbox();
        initCopyButtons();
        initLiveSearch();
        initAuthorCards();
}() );
