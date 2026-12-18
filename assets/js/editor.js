/**
 * BilgiPort — Yazım Editörü.
 * Docs esintili araç çubuğu, Markdown kısayolları, Görsel/Kod sekmeleri,
 * yerel otomatik taslak ve REST üzerinden yayın.
 *
 * @package BilgiPort
 * @license GPL-2.0-or-later
 */
( function () {
        'use strict';

        if ( ! document.getElementById( 'bpEditorApp' ) ) {
                return;
        }

        var cfg = window.bilgiportEditor || {};
        var i18n = cfg.i18n || {};
        var msg = i18n;

        var visual = document.getElementById( 'bpEditorVisual' );
        var codeArea = document.getElementById( 'bpEditorCode' );
        var titleInput = document.getElementById( 'bpEditorTitle' );
        var typeSelect = document.getElementById( 'bpEditorType' );
        var catList = document.getElementById( 'bpEditorCatList' );
        var tagsInput = document.getElementById( 'bpEditorTags' );
        var excerptInput = document.getElementById( 'bpEditorExcerpt' );
        var videoFields = document.getElementById( 'bpEditorVideoFields' );
        var videoUrlInput = document.getElementById( 'bpEditorVideoUrl' );
        var photoFields = document.getElementById( 'bpEditorPhotoFields' );
        var licenseSelect = document.getElementById( 'bpEditorLicense' );
        var featuredPreview = document.getElementById( 'bpEditorFeaturedPreview' );
        var wordsEl = document.getElementById( 'bpEditorWords' );
        var charsEl = document.getElementById( 'bpEditorChars' );
        var limitEl = document.getElementById( 'bpEditorLimit' );
        var saveStateEl = document.getElementById( 'bpEditorSaveState' );
        var messageEl = document.getElementById( 'bpEditorMessage' );
        var publishBtn = document.getElementById( 'bpEditorPublish' );
        var draftBtn = document.getElementById( 'bpEditorSaveDraft' );

        if ( ! visual ) {
                return;
        }

        var state = {
                type: 'post',
                editId: 0,
                featuredId: 0,
                tab: 'visual',
                dirty: false,
                savedRange: null
        };

        /* =====================================================
           Temel yardımcılar
           ===================================================== */

        function exec( command, value ) {
                try {
                        document.execCommand( command, false, value || null );
                } catch ( err ) {
                        /* bazı komutlar desteklenmeyebilir */
                }
        }

        function focusEditor() {
                visual.focus();
        }

        function saveSelection() {
                var sel = window.getSelection();
                if ( sel && sel.rangeCount > 0 ) {
                        var range = sel.getRangeAt( 0 );
                        if ( visual.contains( range.commonAncestorContainer ) ) {
                                state.savedRange = range.cloneRange();
                        }
                }
        }

        function restoreSelection() {
                if ( state.savedRange ) {
                        focusEditor();
                        var sel = window.getSelection();
                        sel.removeAllRanges();
                        sel.addRange( state.savedRange );
                }
        }

        function insertHtml( html ) {
                restoreSelection();
                exec( 'insertHTML', html );
        }

        function show( el, on ) {
                if ( el ) {
                        el.hidden = ! on;
                }
        }

        function setMessage( text, kind ) {
                if ( ! messageEl ) {
                        return;
                }
                messageEl.textContent = text;
                messageEl.className = 'bp-editor-message' + ( kind ? ' is-' + kind : '' );
        }

        function setSaveState( text ) {
                if ( saveStateEl ) {
                        saveStateEl.textContent = text;
                }
        }

        function openDialog( id ) {
                var dialog = document.getElementById( id );
                if ( dialog && typeof dialog.showModal === 'function' ) {
                        saveSelection();
                        dialog.showModal();
                }
                return dialog;
        }

        function closeDialogs() {
                Array.prototype.forEach.call( document.querySelectorAll( 'dialog[open]' ), function ( d ) {
                        d.close();
                } );
        }

        /* =====================================================
           Markdown kısayolları
           ===================================================== */

        function caretTextBefore() {
                var sel = window.getSelection();
                if ( ! sel || sel.rangeCount === 0 ) {
                        return { node: null, offset: 0, text: '' };
                }
                var range = sel.getRangeAt( 0 );
                var node = range.startContainer;

                if ( ! node || node.nodeType !== Node.TEXT_NODE ) {
                        return { node: null, offset: 0, text: '' };
                }

                return {
                        node: node,
                        offset: range.startOffset,
                        text: ( node.textContent || '' ).slice( 0, range.startOffset )
                };
        }

        function replaceTextBefore( ctx, fromIndex, html ) {
                var range = document.createRange();
                range.setStart( ctx.node, fromIndex );
                range.setEnd( ctx.node, ctx.offset );
                var sel = window.getSelection();
                sel.removeAllRanges();
                sel.addRange( range );

                if ( '' === html ) {
                        sel.getRangeAt( 0 ).deleteContents();
                        return;
                }

                exec( 'insertHTML', html );
        }

        var blockRules = [
                { pattern: /^##$/, block: 'h3' },
                { pattern: /^#$/, block: 'h2' },
                { pattern: /^>$/, block: 'blockquote' },
                { pattern: /^[-*]$/, list: 'insertUnorderedList' },
                { pattern: /^\d+\.$/, list: 'insertOrderedList' }
        ];

        var inlineRules = [
                { pattern: /\*\*([^*]+)\*\*$/, tag: 'strong' },
                { pattern: /(?<!\*)\*([^*\s][^*]*)\*$/, tag: 'em' },
                { pattern: /(?<!_)_([^_\s][^_]*)_$/, tag: 'em' },
                { pattern: /~~([^~]+)~~$/, tag: 's' },
                { pattern: /`([^`\s][^`]*)`$/, tag: 'code' }
        ];

        function tryBlockShortcuts() {
                var ctx = caretTextBefore();
                if ( ! ctx.node ) {
                        return false;
                }

                for ( var i = 0; i < blockRules.length; i++ ) {
                        var rule = blockRules[ i ];
                        var match = ctx.text.match( rule.pattern );
                        if ( match ) {
                                replaceTextBefore( ctx, ctx.offset - match[ 0 ].length, '' );
                                if ( rule.block ) {
                                        exec( 'formatBlock', '<' + rule.block.toUpperCase() + '>' );
                                } else if ( rule.list ) {
                                        exec( rule.list );
                                }
                                return true;
                        }
                }
                return false;
        }

        function tryInlineShortcuts() {
                var ctx = caretTextBefore();
                if ( ! ctx.node ) {
                        return false;
                }

                for ( var i = 0; i < inlineRules.length; i++ ) {
                        var rule = inlineRules[ i ];
                        var match = ctx.text.match( rule.pattern );
                        if ( match ) {
                                var full = match[ 0 ];
                                var inner = match[ 1 ];
                                var html = '<' + rule.tag + '>' + escapeHtml( inner ) + '</' + rule.tag + '>';
                                replaceTextBefore( ctx, ctx.offset - full.length, html + '&#8203;' );
                                return true;
                        }
                }
                return false;
        }

        function escapeHtml( text ) {
                return text
                        .replace( /&/g, '&amp;' )
                        .replace( /</g, '&lt;' )
                        .replace( />/g, '&gt;' )
                        .replace( /"/g, '&quot;' );
        }

        function tryHrShortcut() {
                var sel = window.getSelection();
                if ( ! sel || sel.rangeCount === 0 ) {
                        return false;
                }
                var range = sel.getRangeAt( 0 );
                var node = range.startContainer;
                var block = node && node.nodeType === Node.TEXT_NODE ? node.parentElement : node;
                if ( ! block ) {
                        return false;
                }
                block = block.closest ? block.closest( 'p, h1, h2, h3, h4, li' ) : null;
                if ( block && '---' === ( block.textContent || '' ).trim() ) {
                        range.selectNodeContents( block );
                        sel.removeAllRanges();
                        sel.addRange( range );
                        exec( 'insertHorizontalRule' );
                        if ( block.parentNode ) {
                                block.remove();
                        }
                        return true;
                }
                return false;
        }

        visual.addEventListener( 'keydown', function ( e ) {
                if ( ' ' === e.key ) {
                        if ( tryBlockShortcuts() || tryInlineShortcuts() ) {
                                e.preventDefault();
                                updateCounters();
                                state.dirty = true;
                        }
                } else if ( 'Enter' === e.key && ! e.shiftKey ) {
                        if ( tryHrShortcut() ) {
                                e.preventDefault();
                                updateCounters();
                        }
                } else if ( ( e.ctrlKey || e.metaKey ) && 'k' === e.key.toLowerCase() ) {
                        e.preventDefault();
                        openLinkDialog();
                } else if ( ( e.ctrlKey || e.metaKey ) && 's' === e.key.toLowerCase() ) {
                        e.preventDefault();
                        saveLocalDraft();
                        setSaveState( msg.savedLocal );
                }
        } );

        /* =====================================================
           Araç çubuğu işlemleri
           ===================================================== */

        function applyFontSize( pt ) {
                exec( 'styleWithCSS', false );
                exec( 'fontSize', '7' );

                var fonts = visual.querySelectorAll( 'font[size="7"]' );
                Array.prototype.forEach.call( fonts, function ( fontEl ) {
                        var span = document.createElement( 'span' );
                        span.style.fontSize = pt;
                        while ( fontEl.firstChild ) {
                                span.appendChild( fontEl.firstChild );
                        }
                        if ( fontEl.parentNode ) {
                                fontEl.parentNode.replaceChild( span, fontEl );
                        }
                } );

                exec( 'styleWithCSS', true );
        }

        function toggleCode() {
                restoreSelection();
                var sel = window.getSelection();
                if ( ! sel || sel.rangeCount === 0 ) {
                        return;
                }
                var range = sel.getRangeAt( 0 );
                var container = range.commonAncestorContainer;
                var codeEl = container.nodeType === Node.ELEMENT_NODE
                        ? container.closest( 'code' )
                        : container.parentElement && container.parentElement.closest( 'code' );

                if ( codeEl ) {
                        var parent = codeEl.parentNode;
                        while ( codeEl.firstChild ) {
                                parent.insertBefore( codeEl.firstChild, codeEl );
                        }
                        codeEl.remove();
                } else {
                        var text = sel.toString();
                        if ( text ) {
                                exec( 'insertHTML', '<code>' + escapeHtml( text ) + '</code>' );
                        }
                }
        }

        function insertTable() {
                var html = '<table><tbody>';
                for ( var r = 0; r < 3; r++ ) {
                        html += '<tr>';
                        for ( var c = 0; c < 3; c++ ) {
                                html += '<td>&nbsp;</td>';
                        }
                        html += '</tr>';
                }
                html += '</tbody></table><p><br /></p>';
                restoreSelection();
                exec( 'insertHTML', html );
        }

        function openLinkDialog() {
                saveSelection();
                var sel = window.getSelection();
                var textInput = document.getElementById( 'bpLinkText' );
                var urlInput = document.getElementById( 'bpLinkUrl' );

                if ( sel && sel.toString() && textInput ) {
                        textInput.value = sel.toString();
                } else if ( textInput ) {
                        textInput.value = '';
                }
                if ( urlInput ) {
                        urlInput.value = '';
                }

                openDialog( 'bpEditorLinkDialog' );
        }

        function insertLink() {
                var textInput = document.getElementById( 'bpLinkText' );
                var urlInput = document.getElementById( 'bpLinkUrl' );
                var url = urlInput ? urlInput.value.trim() : '';
                var text = textInput ? textInput.value.trim() : '';

                if ( ! url ) {
                        return;
                }

                if ( ! /^https?:\/\//i.test( url ) ) {
                        url = 'https://' + url;
                }

                var sel = window.getSelection();
                restoreSelection();

                if ( sel && sel.toString() && ! text ) {
                        exec( 'createLink', url );
                } else if ( text ) {
                        exec( 'insertHTML', '<a href="' + escapeHtml( url ) + '">' + escapeHtml( text ) + '</a>&#8203;' );
                }

                closeDialogs();
        }

        document.addEventListener( 'click', function ( e ) {
                var cmdBtn = e.target.closest( '[data-cmd]' );
                var actBtn = e.target.closest( '[data-action]' );
                var menuBtn = e.target.closest( '[data-menu]' );

                if ( cmdBtn && cmdBtn.tagName === 'BUTTON' ) {
                        var cmd = cmdBtn.getAttribute( 'data-cmd' );
                        var value = cmdBtn.value || cmdBtn.getAttribute( 'data-value' ) || null;
                        focusEditor();
                        restoreSelection();
                        exec( cmd, value );
                        state.dirty = true;
                        updateCounters();
                }

                if ( actBtn && actBtn.tagName === 'BUTTON' ) {
                        var action = actBtn.getAttribute( 'data-action' );
                        switch ( action ) {
                                case 'quote':
                                        focusEditor();
                                        restoreSelection();
                                        var inQuote = visual.closest ? null : null;
                                        exec( 'formatBlock', '<BLOCKQUOTE>' );
                                        state.dirty = true;
                                        break;
                                case 'link':
                                        openLinkDialog();
                                        break;
                                case 'table':
                                        focusEditor();
                                        restoreSelection();
                                        insertTable();
                                        state.dirty = true;
                                        break;
                                case 'hr':
                                        focusEditor();
                                        restoreSelection();
                                        exec( 'insertHorizontalRule' );
                                        state.dirty = true;
                                        break;
                                case 'code':
                                        toggleCode();
                                        state.dirty = true;
                                        break;
                                case 'special':
                                        openDialog( 'bpEditorSpecialDialog' );
                                        break;
                                case 'md-help':
                                        openDialog( 'bpEditorMdDialog' );
                                        break;
                                case 'insert-media':
                                        insertMedia();
                                        break;
                                case 'set-featured':
                                        pickFeatured();
                                        break;
                                case 'clear-featured':
                                        state.featuredId = 0;
                                        renderFeatured();
                                        break;
                        }
                }

                if ( menuBtn ) {
                        var menu = menuBtn.getAttribute( 'data-menu' );
                        var details = menuBtn.closest( 'details' );
                        if ( details ) {
                                details.removeAttribute( 'open' );
                        }
                        switch ( menu ) {
                                case 'new':
                                        newDocument();
                                        break;
                                case 'restore':
                                        restoreLocalDraft( true );
                                        break;
                                case 'download':
                                        downloadHtml();
                                        break;
                                case 'print':
                                        window.print();
                                        break;
                        }
                }

                var charBtn = e.target.closest( '.bp-char' );
                if ( charBtn ) {
                        insertHtml( escapeHtml( charBtn.getAttribute( 'data-char' ) ) );
                        state.dirty = true;
                        updateCounters();
                }

                var closeBtn = e.target.closest( '[data-dialog-close]' );
                if ( closeBtn ) {
                        var dialog = closeBtn.closest( 'dialog' );
                        if ( dialog ) {
                                dialog.close();
                        }
                }
        } );

        /* Seçim/renk kontrolleri */
        document.addEventListener( 'input', function ( e ) {
                var el = e.target;

                if ( el.matches && el.matches( '[data-cmd="foreColor"], [data-cmd="hiliteColor"]' ) ) {
                        focusEditor();
                        restoreSelection();
                        exec( 'styleWithCSS', true );
                        exec( el.getAttribute( 'data-cmd' ), el.value );
                        state.dirty = true;
                }

                if ( el.matches && el.matches( '[data-role="fontSize"]' ) ) {
                        focusEditor();
                        restoreSelection();
                        applyFontSize( el.value );
                        state.dirty = true;
                }

                if ( el.matches && el.matches( '[data-role="fontName"]' ) ) {
                        focusEditor();
                        restoreSelection();
                        exec( 'styleWithCSS', true );
                        exec( 'fontName', el.value );
                        state.dirty = true;
                }

                if ( el.matches && el.matches( '[data-role="block"]' ) ) {
                        focusEditor();
                        restoreSelection();
                        exec( 'formatBlock', '<' + el.value.toUpperCase() + '>' );
                        state.dirty = true;
                }
        } );

        /* Bağlantı ekleme */
        var linkInsert = document.getElementById( 'bpLinkInsert' );
        if ( linkInsert ) {
                linkInsert.addEventListener( 'click', insertLink );
        }

        /* =====================================================
           Görsel / Kod sekmeleri
           ===================================================== */

        function sanitizeFragment( html ) {
                var doc = new DOMParser().parseFromString( html, 'text/html' );
                Array.prototype.forEach.call(
                        doc.querySelectorAll( 'script, iframe, object, embed, form, link, meta, base' ),
                        function ( el ) {
                                el.remove();
                        }
                );
                var div = doc.createElement( 'div' );
                div.innerHTML = doc.body.innerHTML;
                return div.innerHTML;
        }

        function setTab( tab ) {
                state.tab = tab;
                var app = document.getElementById( 'bpEditorApp' );
                app.setAttribute( 'data-tab', tab );

                Array.prototype.forEach.call( document.querySelectorAll( '.bp-editor-tab' ), function ( btn ) {
                        var active = btn.getAttribute( 'data-tab' ) === tab;
                        btn.classList.toggle( 'is-active', active );
                        btn.setAttribute( 'aria-selected', active ? 'true' : 'false' );
                } );

                if ( 'code' === tab ) {
                        codeArea.value = visual.innerHTML;
                        show( codeArea, true );
                        show( visual, false );
                } else {
                        if ( codeArea.value.trim() ) {
                                visual.innerHTML = sanitizeFragment( codeArea.value );
                        }
                        show( visual, true );
                        show( codeArea, false );
                }

                updateCounters();
        }

        Array.prototype.forEach.call( document.querySelectorAll( '.bp-editor-tab' ), function ( btn ) {
                btn.addEventListener( 'click', function () {
                        setTab( btn.getAttribute( 'data-tab' ) );
                } );
        } );

        /* =====================================================
           Sayacı ve karakter sınırı
           ===================================================== */

        function getContentText() {
                return ( state.tab === 'code' ? codeArea.value.replace( /<[^>]+>/g, ' ' ) : visual.innerText || '' );
        }

        function updateCounters() {
                var text = getContentText().trim();
                var words = text ? text.split( /\s+/ ).filter( Boolean ).length : 0;
                var chars = text.replace( /\s+/g, '' ).length;

                if ( wordsEl ) {
                        wordsEl.textContent = words + ' ' + msg.words;
                }
                if ( charsEl ) {
                        charsEl.textContent = chars + ' ' + msg.chars;
                }

                if ( 'status' === state.type && limitEl ) {
                        var limit = cfg.charLimit || 500;
                        show( limitEl, true );
                        limitEl.textContent = chars + ' / ' + limit;
                        limitEl.classList.toggle( 'is-over', chars > limit );
                } else if ( limitEl ) {
                        show( limitEl, false );
                }
        }

        visual.addEventListener( 'input', function () {
                state.dirty = true;
                updateCounters();
        } );

        if ( codeArea ) {
                codeArea.addEventListener( 'input', function () {
                        state.dirty = true;
                        updateCounters();
                } );
        }

        /* =====================================================
           İçerik türü, kategoriler ve alan görünürlüğü
           ===================================================== */

        function getTypes() {
                return cfg.types || [];
        }

        function renderCategories() {
                if ( ! catList ) {
                        return;
                }
                catList.innerHTML = '';

                var type = getTypes().filter( function ( t ) {
                        return t.key === state.type;
                } )[ 0 ];

                if ( ! type || ! type.cats || ! type.cats.length ) {
                        var empty = document.createElement( 'p' );
                        empty.className = 'bp-empty-note';
                        empty.textContent = 'status' === state.type ? 'Sosyal gönderilerinde hashtag otomatik toplanır.' : 'Kategori yok — yazı sonrası ekleyebilirsiniz.';
                        catList.appendChild( empty );
                        return;
                }

                type.cats.forEach( function ( cat ) {
                        var label = document.createElement( 'label' );
                        var input = document.createElement( 'input' );
                        input.type = 'checkbox';
                        input.value = cat.id;
                        input.dataset.catName = cat.name;
                        label.appendChild( input );
                        label.appendChild( document.createTextNode( cat.name ) );
                        catList.appendChild( label );
                } );
        }

        function updateTypeFields() {
                show( videoFields, 'video' === state.type );
                show( photoFields, 'photo' === state.type );
        }

        if ( typeSelect ) {
                typeSelect.addEventListener( 'change', function () {
                        state.type = typeSelect.value;
                        renderCategories();
                        updateTypeFields();
                        updateCounters();
                } );
        }

        /* =====================================================
           Öne çıkan görsel ve ortam
           ===================================================== */

        function mediaFrame( options, onSelected ) {
                if ( cfg.mediaEnabled && window.wp && window.wp.media ) {
                        var frame = window.wp.media( options );
                        frame.on( 'select', function () {
                                var attachment = frame.state().get( 'selection' ).first();
                                if ( attachment ) {
                                        onSelected( attachment.toJSON() );
                                }
                        } );
                        frame.open();
                } else {
                        var url = window.prompt( msg.imageUrl || 'Görsel adresi' );
                        if ( url ) {
                                onSelected( { url: url, id: 0, title: '' } );
                        }
                }
        }

        function insertMedia() {
                focusEditor();
                restoreSelection();
                mediaFrame(
                        { multiple: false, library: { type: 'image' } },
                        function ( att ) {
                                var alt = att.title || '';
                                insertHtml( '<img src="' + escapeHtml( att.url ) + '" alt="' + escapeHtml( alt ) + '" />' );
                                state.dirty = true;
                                updateCounters();
                        }
                );
        }

        function pickFeatured() {
                mediaFrame(
                        { multiple: false, library: { type: 'image' } },
                        function ( att ) {
                                state.featuredId = att.id || 0;
                                state.featuredUrl = att.url;
                                renderFeatured();
                                setMessage( msg.selectedImage || 'Öne çıkan görsel seçildi', 'ok' );
                        }
                );
        }

        function renderFeatured() {
                if ( ! featuredPreview ) {
                        return;
                }
                featuredPreview.innerHTML = '';

                if ( state.featuredUrl ) {
                        var img = document.createElement( 'img' );
                        img.src = state.featuredUrl;
                        img.alt = '';
                        featuredPreview.appendChild( img );
                }

                Array.prototype.forEach.call( document.querySelectorAll( '[data-action="clear-featured"]' ), function ( btn ) {
                        btn.hidden = ! state.featuredId;
                } );
        }

        /* =====================================================
           Yerel otomatik taslak
           ===================================================== */

        function draftKey() {
                return 'bilgiportDraft_' + ( state.editId || 'new' );
        }

        function collectPayload() {
                var cats = [];
                if ( catList ) {
                        Array.prototype.forEach.call( catList.querySelectorAll( 'input:checked' ), function ( input ) {
                                cats.push( parseInt( input.value, 10 ) );
                        } );
                }

                return {
                        id: state.editId,
                        title: titleInput ? titleInput.value.trim() : '',
                        html: 'code' === state.tab ? sanitizeFragment( codeArea.value ) : sanitizeFragment( visual.innerHTML ),
                        type: state.type,
                        categories: cats,
                        tags: tagsInput ? tagsInput.value.trim() : '',
                        excerpt: excerptInput ? excerptInput.value.trim() : '',
                        featured: state.featuredId,
                        videoUrl: videoUrlInput ? videoUrlInput.value.trim() : '',
                        license: licenseSelect ? licenseSelect.value : ''
                };
        }

        function saveLocalDraft() {
                var payload = collectPayload();
                var plain = ( payload.html || '' ).replace( /<[^>]+>/g, '' ).replace( /&#8203;/g, '' ).trim();

                if ( ! plain && ! payload.title ) {
                        return;
                }

                try {
                        window.localStorage.setItem(
                                draftKey(),
                                JSON.stringify( { payload: payload, ts: Date.now() } )
                        );
                        setSaveState( msg.savedLocal + ' · ' + new Date().toLocaleTimeString() );
                } catch ( err ) {
                        /* localStorage yok */
                }
        }

        function clearLocalDraft() {
                try {
                        window.localStorage.removeItem( draftKey() );
                } catch ( err ) {
                        /* yok */
                }
        }

        function readLocalDraft() {
                try {
                        var raw = window.localStorage.getItem( draftKey() );
                        return raw ? JSON.parse( raw ) : null;
                } catch ( err ) {
                        return null;
                }
        }

        function applyPayload( payload ) {
                state.type = payload.type || 'post';
                state.editId = payload.id || 0;
                state.featuredId = payload.featured || 0;

                if ( typeSelect ) {
                        typeSelect.value = state.type;
                }
                if ( titleInput ) {
                        titleInput.value = payload.title || '';
                }
                if ( tagsInput ) {
                        tagsInput.value = payload.tags || '';
                }
                if ( excerptInput ) {
                        excerptInput.value = payload.excerpt || '';
                }
                if ( videoUrlInput ) {
                        videoUrlInput.value = payload.videoUrl || '';
                }
                if ( licenseSelect && payload.license ) {
                        licenseSelect.value = payload.license;
                }

                renderCategories();
                updateTypeFields();

                if ( visual ) {
                        visual.innerHTML = payload.html || '<p><br /></p>';
                }

                if ( payload.categories && payload.categories.length ) {
                        Array.prototype.forEach.call( catList.querySelectorAll( 'input' ), function ( input ) {
                                input.checked = payload.categories.indexOf( parseInt( input.value, 10 ) ) !== -1;
                        } );
                }

                updateCounters();
        }

        function restoreLocalDraft( announce ) {
                var draft = readLocalDraft();

                if ( ! draft || ! draft.payload ) {
                        if ( announce ) {
                                setMessage( msg.noDraft || 'Yerel taslak bulunamadı.', '' );
                        }
                        return;
                }

                applyPayload( draft.payload );
                clearLocalDraft();
                setMessage( msg.restored + ' (' + new Date( draft.ts ).toLocaleString() + ')', 'ok' );
        }

        function newDocument() {
                if ( ! window.confirm( 'Belgeyi temizlemek istediğinizden emin misiniz?' ) ) {
                        return;
                }
                visual.innerHTML = '<p><br /></p>';
                if ( codeArea ) {
                        codeArea.value = '';
                }
                if ( titleInput ) {
                        titleInput.value = '';
                }
                if ( tagsInput ) {
                        tagsInput.value = '';
                }
                if ( excerptInput ) {
                        excerptInput.value = '';
                }
                if ( videoUrlInput ) {
                        videoUrlInput.value = '';
                }
                state.featuredId = 0;
                state.featuredUrl = '';
                state.editId = 0;
                renderFeatured();
                clearLocalDraft();
                renderCategories();
                updateCounters();
                setMessage( msg.clearDraft || 'Belge temizlendi.', '' );
        }

        function downloadHtml() {
                var payload = collectPayload();
                var doc = '<!doctype html><html lang="tr"><head><meta charset="utf-8"><title>' + escapeHtml( payload.title || 'Belge' ) + '</title></head><body>' + payload.html + '</body></html>';
                var blob = new Blob( [ doc ], { type: 'text/html' } );
                var link = document.createElement( 'a' );
                link.href = URL.createObjectURL( blob );
                link.download = ( payload.title || 'belge' ).toLowerCase().replace( /[^\w\u00c0-\u024f]+/g, '-' ) + '.html';
                link.click();
                URL.revokeObjectURL( link.href );
                setMessage( msg.downloaded || 'HTML dosyası indirildi.', 'ok' );
        }

        setInterval( function () {
                if ( state.dirty ) {
                        saveLocalDraft();
                        state.dirty = false;
                }
        }, ( ( cfg.defaults && cfg.defaults.autosave ) || 20 ) * 1000 );

        window.addEventListener( 'beforeunload', function () {
                if ( state.dirty ) {
                        saveLocalDraft();
                }
        } );

        /* =====================================================
           Yayın (REST)
           ===================================================== */

        function publishContent( status ) {
                var payload = collectPayload();
                var plain = ( payload.html || '' ).replace( /<[^>]+>/g, '' ).replace( /&#8203;/g, '' ).trim();

                if ( 'status' !== payload.type && ! payload.title ) {
                        setMessage( msg.titleRequired || 'Başlık gerekli.', 'err' );
                        if ( titleInput ) {
                                titleInput.focus();
                        }
                        return;
                }

                if ( ! plain && ! state.featuredId ) {
                        setMessage( msg.emptyContent || 'İçerik boş görünüyor.', 'err' );
                        return;
                }

                if ( 'status' === payload.type ) {
                        var limit = cfg.charLimit || 500;
                        if ( plain.length > limit ) {
                                setMessage( msg.limitReached || 'Karakter sınırı aşıldı!', 'err' );
                                return;
                        }
                }

                payload.status = status;

                publishBtn.disabled = true;
                draftBtn.disabled = true;
                setMessage( msg.saving || 'Kaydediliyor…', '' );

                window.fetch( cfg.restUrl, {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: {
                                'Content-Type': 'application/json',
                                'X-WP-Nonce': cfg.nonce
                        },
                        body: JSON.stringify( payload )
                } )
                        .then( function ( res ) {
                                return res.json().then( function ( data ) {
                                        return { ok: res.ok, data: data };
                                } );
                        } )
                        .then( function ( result ) {
                                publishBtn.disabled = false;
                                draftBtn.disabled = false;

                                if ( result.ok && result.data && ! result.data.code ) {
                                        state.editId = result.data.id || state.editId;
                                        clearLocalDraft();
                                        state.dirty = false;
                                        setMessage(
                                                ( result.data.message || '' ) +
                                                ( result.data.link ? ' → ' : '' ),
                                                'ok'
                                        );

                                        if ( result.data.link ) {
                                                var link = document.createElement( 'a' );
                                                link.href = result.data.link;
                                                link.textContent = 'Görüntüle ↗';
                                                link.target = '_blank';
                                                link.rel = 'noopener';
                                                messageEl.appendChild( document.createTextNode( ' ' ) );
                                                messageEl.appendChild( link );
                                        }
                                } else {
                                        var message = ( result.data && result.data.message ) || msg.error || 'Kaydedilemedi.';
                                        setMessage( message, 'err' );
                                }
                        } )
                        .catch( function () {
                                publishBtn.disabled = false;
                                draftBtn.disabled = false;
                                setMessage( msg.error || 'Kaydedilemedi.', 'err' );
                        } );
        }

        if ( publishBtn ) {
                publishBtn.addEventListener( 'click', function () {
                        publishContent( 'publish' );
                } );
        }

        if ( draftBtn ) {
                draftBtn.addEventListener( 'click', function () {
                        publishContent( 'draft' );
                } );
        }

        /* =====================================================
           Profil: görsel yükleme ve sosyal bağlantılar
           ===================================================== */

        function initProfile() {
                var card = document.getElementById( 'bpProfileCard' );
                var dialog = document.getElementById( 'bpProfileDialog' );

                if ( ! card || ! dialog || ! cfg.profile ) {
                        return;
                }

                var pi = cfg.profile.i18n || {};
                var avatarImg = document.getElementById( 'bpProfileAvatarImg' );
                var changeBtn = document.getElementById( 'bpProfileChangeBtn' );
                var removeBtn = document.getElementById( 'bpProfileRemoveBtn' );
                var errorEl = document.getElementById( 'bpProfileError' );
                var preview = document.getElementById( 'bpProfilePreview' );
                var drop = document.getElementById( 'bpProfileDrop' );
                var fileInput = document.getElementById( 'bpProfileFile' );
                var libGrid = document.getElementById( 'bpProfileLibGrid' );
                var libUse = document.getElementById( 'bpProfileLibUse' );
                var msgEl = document.getElementById( 'bpProfileMessage' );
                var linkList = document.getElementById( 'bpProfileLinkList' );
                var linkAdd = document.getElementById( 'bpProfileLinkAdd' );
                var linksSave = document.getElementById( 'bpProfileLinksSave' );

                var selectedAttachment = 0;
                var selectedFile = null;

                function setMsg( text, kind ) {
                        if ( ! msgEl ) {
                                return;
                        }
                        msgEl.textContent = text || '';
                        msgEl.className = 'bp-profile-message' + ( kind ? ' is-' + kind : '' );
                }

                function setErr( text ) {
                        if ( errorEl ) {
                                errorEl.textContent = text || '';
                        }
                }

                function applyAvatar( url ) {
                        if ( avatarImg && url ) {
                                avatarImg.src = url;
                        }
                        if ( removeBtn ) {
                                removeBtn.hidden = false;
                        }
                }

                /* ---- Sekmeler ---- */
                Array.prototype.forEach.call( dialog.querySelectorAll( '.bp-profile-tab' ), function ( tab ) {
                        tab.addEventListener( 'click', function () {
                                var pane = tab.getAttribute( 'data-pane' );
                                Array.prototype.forEach.call( dialog.querySelectorAll( '.bp-profile-tab' ), function ( t ) {
                                        var on = t === tab;
                                        t.classList.toggle( 'is-active', on );
                                        t.setAttribute( 'aria-selected', on ? 'true' : 'false' );
                                } );
                                Array.prototype.forEach.call( dialog.querySelectorAll( '.bp-profile-pane' ), function ( p ) {
                                        p.hidden = p.getAttribute( 'data-pane' ) !== pane;
                                } );

                                if ( 'library' === pane && libGrid && ! libGrid.dataset.loaded ) {
                                        loadLibrary();
                                }
                        } );
                } );

                /* ---- Ortam kütüphanesi ---- */
                function loadLibrary() {
                        window.fetch( '/wp-json/wp/v2/media?per_page=40&media_type=image&_fields=id,source_url,mime_type,date', {
                                credentials: 'same-origin',
                                headers: { 'X-WP-Nonce': cfg.nonce }
                        } )
                                .then( function ( res ) {
                                        return res.json();
                                } )
                                .then( function ( items ) {
                                        libGrid.innerHTML = '';
                                        libGrid.dataset.loaded = '1';

                                        if ( ! Array.isArray( items ) || ! items.length ) {
                                                libGrid.innerHTML = '<p class="bp-profile-libempty">Ortam kütüphanesinde görsel yok.</p>';
                                                return;
                                        }

                                        items.forEach( function ( item ) {
                                                var btn = document.createElement( 'button' );
                                                btn.type = 'button';
                                                btn.className = 'bp-profile-libgrid__item';
                                                btn.setAttribute( 'data-id', item.id );
                                                btn.setAttribute( 'title', item.mime_type || '' );
                                                var img = document.createElement( 'img' );
                                                img.src = item.source_url;
                                                img.alt = '';
                                                img.loading = 'lazy';
                                                btn.appendChild( img );
                                                btn.addEventListener( 'click', function () {
                                                        Array.prototype.forEach.call( libGrid.querySelectorAll( '.is-selected' ), function ( sel ) {
                                                                sel.classList.remove( 'is-selected' );
                                                        } );
                                                        btn.classList.add( 'is-selected' );
                                                        selectedAttachment = parseInt( item.id, 10 );
                                                        selectedFile = null;
                                                        if ( libUse ) {
                                                                libUse.disabled = false;
                                                        }
                                                } );
                                                libGrid.appendChild( btn );
                                        } );
                                } )
                                .catch( function () {
                                        libGrid.innerHTML = '<p class="bp-profile-libempty">Ortam kütüphanesi yüklenemedi.</p>';
                                } );
                }

                if ( libUse ) {
                        libUse.addEventListener( 'click', function () {
                                if ( ! selectedAttachment ) {
                                        return;
                                }
                                setErr( '' );
                                saveAvatar( JSON.stringify( { attachmentId: selectedAttachment } ), null );
                        } );
                }

                /* ---- Yükleme akışı ---- */

                function readGifFrames( buffer ) {
                        var bytes = new Uint8Array( buffer );
                        if ( bytes.length < 10 || bytes[ 0 ] !== 0x47 || bytes[ 1 ] !== 0x49 || bytes[ 2 ] !== 0x46 ) {
                                return 0;
                        }

                        var pos = 6 + 7;
                        var flags = bytes[ 10 ];
                        if ( flags & 0x80 ) {
                                pos += 3 * ( 2 << ( flags & 0x07 ) );
                        }

                        var frames = 0;
                        while ( pos < bytes.length ) {
                                var block = bytes[ pos ];
                                pos += 1;

                                if ( block === 0x21 ) {
                                        if ( pos >= bytes.length ) {
                                                break;
                                        }
                                        pos += 1;
                                        while ( pos < bytes.length ) {
                                                var size = bytes[ pos ];
                                                pos += 1;
                                                if ( size === 0 ) {
                                                        break;
                                                }
                                                pos += size;
                                        }
                                } else if ( block === 0x2C ) {
                                        frames += 1;
                                        if ( pos + 9 > bytes.length ) {
                                                break;
                                        }
                                        var lflags = bytes[ pos + 8 ];
                                        pos += 9;
                                        if ( lflags & 0x80 ) {
                                                pos += 3 * ( 2 << ( lflags & 0x07 ) );
                                        }
                                        pos += 1;
                                        while ( pos < bytes.length ) {
                                                var ssize = bytes[ pos ];
                                                pos += 1;
                                                if ( ssize === 0 ) {
                                                        break;
                                                }
                                                pos += ssize;
                                        }
                                } else {
                                        break;
                                }
                        }

                        return frames;
                }

                function validateFile( file ) {
                        var ext = ( file.name.split( '.' ).pop() || '' ).toLowerCase();
                        var isJxl = 'jxl' === ext || 'jpxl' === ext;

                        if ( [ 'gif', 'webp', 'jxl', 'jpxl' ].indexOf( ext ) === -1 ) {
                                return Promise.reject( pi.invalidType || 'Yalnızca animasyonlu GIF, WebP ve JPEG XL (.jxl / .jpxl) kabul edilir.' );
                        }

                        if ( isJxl ) {
                                return Promise.resolve( { file: file, url: URL.createObjectURL( file ), note: 'JPEG XL' } );
                        }

                        return new Promise( function ( resolve, reject ) {
                                var url = URL.createObjectURL( file );
                                var img = new Image();
                                img.onload = function () {
                                        if ( 128 !== img.naturalWidth || 128 !== img.naturalHeight ) {
                                                URL.revokeObjectURL( url );
                                                reject( ( pi.exactSize || 'Görsel tam olarak 128×128 piksel olmalıdır.' ) + ' ( ' + img.naturalWidth + '×' + img.naturalHeight + ' px )' );
                                                return;
                                        }

                                        if ( 'gif' === ext ) {
                                                file.arrayBuffer().then( function ( buffer ) {
                                                        var frames = readGifFrames( buffer );
                                                        if ( frames < 2 ) {
                                                                URL.revokeObjectURL( url );
                                                                reject( pi.animatedGif || 'GIF dosyası animasyonlu değil.' );
                                                                return;
                                                        }
                                                        resolve( { file: file, url: url, note: frames + ' kare' } );
                                                } );
                                                return;
                                        }

                                        resolve( { file: file, url: url, note: '' } );
                                };
                                img.onerror = function () {
                                        URL.revokeObjectURL( url );
                                        reject( pi.notAnimated || 'Dosya okunamadı.' );
                                };
                                img.src = url;
                        } );
                }

                function handleFile( file ) {
                        setErr( '' );

                        validateFile( file ).then( function ( result ) {
                                selectedFile = result.file;
                                selectedAttachment = 0;
                                if ( libUse ) {
                                        libUse.disabled = true;
                                }

                                if ( preview ) {
                                        preview.hidden = false;
                                        var img = preview.querySelector( 'img' );
                                        var note = preview.querySelector( 'span' );
                                        if ( img ) {
                                                img.src = result.url;
                                        }
                                        if ( note ) {
                                                note.textContent = ( file.name || '' ) + ( result.note ? ' · ' + result.note : '' );
                                        }
                                }

                                saveAvatar( null, selectedFile );
                        } ).catch( function ( errText ) {
                                setErr( String( errText ) );
                                if ( preview ) {
                                        preview.hidden = true;
                                }
                        } );
                }

                function saveAvatar( jsonBody, file ) {
                        setErr( '' );
                        setMsg( pi.uploading || 'Görsel yükleniyor…', '' );

                        var options = {
                                method: 'POST',
                                credentials: 'same-origin',
                                headers: { 'X-WP-Nonce': cfg.nonce }
                        };

                        if ( file ) {
                                var form = new FormData();
                                form.append( 'image', file );
                                options.body = form;
                        } else {
                                options.headers[ 'Content-Type' ] = 'application/json';
                                options.body = jsonBody;
                        }

                        window.fetch( cfg.profile.avatarUrl, options )
                                .then( function ( res ) {
                                        return res.json().then( function ( data ) {
                                                return { ok: res.ok, data: data };
                                        } );
                                } )
                                .then( function ( result ) {
                                        if ( result.ok && result.data && result.data.saved ) {
                                                setMsg( pi.saved || 'Profil görseli güncellendi.', 'ok' );
                                                applyAvatar( result.data.url );
                                                if ( dialog.open ) {
                                                        window.setTimeout( function () {
                                                                dialog.close();
                                                        }, 900 );
                                                }
                                        } else if ( result.data && result.data.message ) {
                                                setMsg( '', '' );
                                                setErr( result.data.message );
                                        } else {
                                                setMsg( '', '' );
                                                setErr( pi.error || 'İşlem başarısız.' );
                                        }
                                } )
                                .catch( function () {
                                        setMsg( '', '' );
                                        setErr( pi.error || 'İşlem başarısız.' );
                                } );
                }

                if ( drop && fileInput ) {
                        drop.addEventListener( 'click', function () {
                                fileInput.click();
                        } );

                        drop.addEventListener( 'keydown', function ( e ) {
                                if ( 'Enter' === e.key || ' ' === e.key ) {
                                        e.preventDefault();
                                        fileInput.click();
                                }
                        } );

                        fileInput.addEventListener( 'change', function () {
                                if ( fileInput.files && fileInput.files[ 0 ] ) {
                                        handleFile( fileInput.files[ 0 ] );
                                }
                        } );

                        [ 'dragenter', 'dragover' ].forEach( function ( ev ) {
                                drop.addEventListener( ev, function ( e ) {
                                        e.preventDefault();
                                        drop.classList.add( 'is-over' );
                                } );
                        } );

                        [ 'dragleave', 'drop' ].forEach( function ( ev ) {
                                drop.addEventListener( ev, function ( e ) {
                                        e.preventDefault();
                                        drop.classList.remove( 'is-over' );
                                } );
                        } );

                        drop.addEventListener( 'drop', function ( e ) {
                                var files = e.dataTransfer && e.dataTransfer.files;
                                if ( files && files[ 0 ] ) {
                                        handleFile( files[ 0 ] );
                                }
                        } );
                }

                if ( changeBtn ) {
                        changeBtn.addEventListener( 'click', function () {
                                setErr( '' );
                                if ( typeof dialog.showModal === 'function' ) {
                                        dialog.showModal();
                                }
                        } );
                }

                if ( removeBtn ) {
                        removeBtn.addEventListener( 'click', function () {
                                window.fetch( cfg.profile.avatarUrl, {
                                        method: 'DELETE',
                                        credentials: 'same-origin',
                                        headers: { 'X-WP-Nonce': cfg.nonce }
                                } )
                                        .then( function ( res ) {
                                                return res.json();
                                        } )
                                        .then( function ( data ) {
                                                if ( data && data.removed ) {
                                                        setMsg( pi.removed || 'Profil görseli kaldırıldı.', 'ok' );
                                                        if ( avatarImg && data.avatar ) {
                                                                avatarImg.src = data.avatar;
                                                        }
                                                        removeBtn.hidden = true;
                                                } else {
                                                        setMsg( pi.removedError || 'Görsel kaldırılamadı.', 'err' );
                                                }
                                        } )
                                        .catch( function () {
                                                setMsg( pi.removedError || 'Görsel kaldırılamadı.', 'err' );
                                        } );
                        } );

                        removeBtn.hidden = ! cfg.profile.hasAvatar;
                }

                /* ---- Sosyal bağlantılar ---- */

                function addLinkRow( label, url ) {
                        var row = document.createElement( 'div' );
                        row.className = 'bp-profile-links__row';
                        row.innerHTML = '<input type="text" class="bp-link-label" placeholder="' + ( pi.linkLabel || 'Başlık' ) + '" />' +
                                '<input type="url" class="bp-link-url" placeholder="https://" />' +
                                '<button type="button" class="bp-profile-links__remove" title="Kaldır"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="15" height="15" aria-hidden="true"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg></button>';

                        var labelInput = row.querySelector( '.bp-link-label' );
                        var urlInput = row.querySelector( '.bp-link-url' );
                        if ( labelInput && label ) {
                                labelInput.value = label;
                        }
                        if ( urlInput && url ) {
                                urlInput.value = url;
                        }

                        row.querySelector( '.bp-profile-links__remove' ).addEventListener( 'click', function () {
                                row.remove();
                        } );

                        linkList.appendChild( row );

                        var focusTarget = urlInput;
                        if ( focusTarget ) {
                                focusTarget.focus();
                        }
                }

                if ( linkAdd && linkList ) {
                        linkAdd.addEventListener( 'click', function () {
                                if ( linkList.querySelectorAll( '.bp-profile-links__row' ).length >= 10 ) {
                                        setMsg( 'En fazla 10 sosyal bağlantı eklenebilir.', 'err' );
                                        return;
                                }
                                addLinkRow( '', '' );
                        } );
                }

                if ( linkList ) {
                        Array.prototype.forEach.call( linkList.querySelectorAll( '.bp-profile-links__remove' ), function ( btn ) {
                                btn.addEventListener( 'click', function () {
                                        btn.closest( '.bp-profile-links__row' ).remove();
                                } );
                        } );
                }

                if ( linksSave ) {
                        linksSave.addEventListener( 'click', function () {
                                var links = [];
                                Array.prototype.forEach.call( linkList.querySelectorAll( '.bp-profile-links__row' ), function ( row ) {
                                        var label = ( row.querySelector( '.bp-link-label' ) || {} ).value || '';
                                        var url = ( ( row.querySelector( '.bp-link-url' ) || {} ).value || '' ).trim();
                                        if ( url ) {
                                                links.push( { label: label.trim(), url: url } );
                                        }
                                } );

                                setMsg( '', '' );

                                window.fetch( cfg.profile.linksUrl, {
                                        method: 'POST',
                                        credentials: 'same-origin',
                                        headers: {
                                                'Content-Type': 'application/json',
                                                'X-WP-Nonce': cfg.nonce
                                        },
                                        body: JSON.stringify( { links: links } )
                                } )
                                        .then( function ( res ) {
                                                return res.json();
                                        } )
                                        .then( function ( data ) {
                                                if ( data && data.saved ) {
                                                        setMsg( pi.linksSaved || 'Sosyal bağlantılar kaydedildi.', 'ok' );
                                                } else {
                                                        setMsg( ( data && data.message ) || pi.error || 'Kaydedilemedi.', 'err' );
                                                }
                                        } )
                                        .catch( function () {
                                                setMsg( pi.error || 'Kaydedilemedi.', 'err' );
                                        } );
                        } );
                }
        }

        initProfile();

        /* =====================================================
           Düzenleme modu ( başlangıç verisi )
           ===================================================== */

        function initFromConfig() {
                var edit = cfg.editPost;

                if ( edit ) {
                        applyPayload( {
                                id: edit.id,
                                title: edit.title,
                                html: edit.html,
                                type: edit.type,
                                categories: edit.terms || [],
                                tags: '',
                                excerpt: edit.excerpt || '',
                                featured: edit.featured || 0,
                                videoUrl: edit.videoUrl || '',
                                license: edit.license || ''
                        } );
                        state.featuredUrl = edit.featuredUrl || '';
                        setMessage( 'Mevcut içerik düzenleniyor (#' + edit.id + ').', '' );
                } else {
                        state.type = cfg.preselectType || 'post';
                        if ( typeSelect ) {
                                typeSelect.value = state.type;
                        }
                        renderCategories();
                        updateTypeFields();

                        /* Otomatik geri yükleme önerisi */
                        var draft = readLocalDraft();
                        if ( draft && draft.payload ) {
                                setMessage( '', '' );
                                messageEl.textContent = ( msg.restored || 'Yerel taslak bulundu' ) + ' (' + new Date( draft.ts ).toLocaleString() + ')';

                                var restoreBtn = document.createElement( 'button' );
                                restoreBtn.type = 'button';
                                restoreBtn.className = 'bp-btn bp-btn--accent bp-btn--small';
                                restoreBtn.textContent = msg.restore || 'Geri yükle';
                                restoreBtn.addEventListener( 'click', function () {
                                        restoreLocalDraft( false );
                                } );

                                var discardBtn = document.createElement( 'button' );
                                discardBtn.type = 'button';
                                discardBtn.className = 'bp-btn bp-btn--ghost bp-btn--small';
                                discardBtn.textContent = msg.discard || 'Yoksay';
                                discardBtn.addEventListener( 'click', function () {
                                        clearLocalDraft();
                                        setMessage( '', '' );
                                } );

                                messageEl.appendChild( document.createTextNode( ' ' ) );
                                messageEl.appendChild( restoreBtn );
                                messageEl.appendChild( document.createTextNode( ' ' ) );
                                messageEl.appendChild( discardBtn );
                        }
                }

                updateCounters();
        }

        /* =====================================================
           Yapıştırma temizliği
           ===================================================== */

        visual.addEventListener( 'paste', function ( e ) {
                e.preventDefault();
                var html = e.clipboardData ? e.clipboardData.getData( 'text/html' ) : '';
                var text = e.clipboardData ? e.clipboardData.getData( 'text/plain' ) : '';

                if ( html ) {
                        exec( 'insertHTML', sanitizeFragment( html ) );
                } else if ( text ) {
                        exec( 'insertText', text );
                }
                state.dirty = true;
                updateCounters();
        } );

        /* =====================================================
           Sekme tuşu: girinti
           ===================================================== */

        visual.addEventListener( 'keydown', function ( e ) {
                if ( 'Tab' === e.key ) {
                        e.preventDefault();
                        exec( e.shiftKey ? 'outdent' : 'indent' );
                }
        } );

        /* ---------- Başlat ---------- */

        exec( 'styleWithCSS', true );

        /* Uma Panel / Customizer varsayılanları */
        var defaults = cfg.defaults || {};
        var fontSelect = document.querySelector( '[data-role="fontName"]' );
        var sizeSelect = document.querySelector( '[data-role="fontSize"]' );

        if ( defaults.font && fontSelect ) {
                for ( var i = 0; i < fontSelect.options.length; i++ ) {
                        if ( fontSelect.options[ i ].value === defaults.font ) {
                                fontSelect.selectedIndex = i;
                                break;
                        }
                }
                visual.style.fontFamily = defaults.font;
        }

        if ( defaults.size && sizeSelect ) {
                for ( var j = 0; j < sizeSelect.options.length; j++ ) {
                        if ( sizeSelect.options[ j ].value === defaults.size ) {
                                sizeSelect.selectedIndex = j;
                                break;
                        }
                }
                visual.style.fontSize = defaults.size;
        }

        initFromConfig();
        renderFeatured();
}() );
