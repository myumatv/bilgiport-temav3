<?php
/**
 * Template Name: Yazım Editörü
 * Description: Temaya özel yazım editörü: Docs tarzı araç çubuğu, Markdown kısayolları, Görsel/Kod sekmeleri ve doğrudan yayın.
 *
 * @package BilgiPort
 */

get_header();
?>

<main id="bp-content" class="bp-editor-page">
        <?php if ( ! is_user_logged_in() ) : ?>
                <section class="bp-editor-gate bp-panel">
                        <h1><?php echo bilgiport_icon( 'edit', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( 'Yazım Editörü', 'bilgiport' ); ?></h1>
                        <p><?php esc_html_e( 'Madde, video, fotoğraf ve sosyal gönderilerini temanın kendi editörüyle yazmak için oturum açın.', 'bilgiport' ); ?></p>
                        <div class="bp-editor-gate__actions">
                                <a class="bp-btn bp-btn--accent" href="<?php echo esc_url( wp_login_url( get_permalink() ) ); ?>"><?php esc_html_e( 'Giriş yap', 'bilgiport' ); ?></a>
                                <?php if ( get_option( 'users_can_register' ) ) : ?>
                                        <a class="bp-btn bp-btn--ghost" href="<?php echo esc_url( wp_registration_url() ); ?>"><?php esc_html_e( 'Kayıt ol', 'bilgiport' ); ?></a>
                                <?php endif; ?>
                        </div>
                </section>

        <?php elseif ( ! current_user_can( 'edit_posts' ) ) : ?>
                <section class="bp-editor-gate bp-panel">
                        <h1><?php echo bilgiport_icon( 'info', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( 'Yetkiniz yok', 'bilgiport' ); ?></h1>
                        <p><?php esc_html_e( 'Editörü kullanmak için katkıda bulunan düzeyinde bir hesaba ihtiyacınız var. Lütfen site yöneticisiyle iletişime geçin.', 'bilgiport' ); ?></p>
                        <a class="bp-btn bp-btn--ghost" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Ana sayfaya dön', 'bilgiport' ); ?></a>
                </section>

        <?php else : ?>
                <?php
                $current_user = wp_get_current_user();
                $avatar_src   = bilgiport_profile_avatar_url( (int) $current_user->ID );
                $avatar_src   = $avatar_src ?: get_avatar_url( (int) $current_user->ID, array( 'size' => 128 ) );
                $user_links   = bilgiport_get_social_links( (int) $current_user->ID );
                ?>

                <!-- Profil kartı: görsel yükleme + sosyal bağlantılar -->
                <section class="bp-profile-card" id="bpProfileCard" data-profile-enabled="<?php echo current_user_can( 'upload_files' ) ? '1' : '0'; ?>">
                        <div class="bp-profile-card__avatar">
                                <img id="bpProfileAvatarImg" src="<?php echo esc_url( $avatar_src ); ?>" alt="<?php esc_attr_e( 'Profil görseli', 'bilgiport' ); ?>" width="96" height="96" />
                        </div>

                        <div class="bp-profile-card__main">
                                <span class="bp-profile-card__name">
                                        <?php echo esc_html( $current_user->display_name ); ?>
                                        <?php if ( get_user_meta( (int) $current_user->ID, 'bilgiport_verified', true ) ) : ?>
                                                <span class="bp-author__badge" title="<?php esc_attr_e( 'Onaylı yazar', 'bilgiport' ); ?>"><?php echo bilgiport_icon( 'verified', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
                                        <?php endif; ?>
                                </span>
                                <span class="bp-profile-card__handle">@<?php echo esc_html( $current_user->user_nicename ); ?></span>
                                <p class="bp-profile-card__hint"><?php esc_html_e( 'Profil görseli: tam 128×128 px, animasyonlu GIF, WebP veya JPEG XL (.jxl / .jpxl).', 'bilgiport' ); ?></p>
                        </div>

                        <div class="bp-profile-card__actions">
                                <?php if ( current_user_can( 'upload_files' ) ) : ?>
                                        <button type="button" class="bp-btn bp-btn--accent" id="bpProfileChangeBtn">
                                                <?php echo bilgiport_icon( 'image', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                                <?php esc_html_e( 'Profil görseli ekle / değiştir', 'bilgiport' ); ?>
                                        </button>
                                        <button type="button" class="bp-btn bp-btn--ghost" id="bpProfileRemoveBtn" hidden>
                                                <?php echo bilgiport_icon( 'trash', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                                <?php esc_html_e( 'Görseli kaldır', 'bilgiport' ); ?>
                                        </button>
                                <?php else : ?>
                                        <span class="bp-uma-note"><?php esc_html_e( 'Görsel yükleme için ortam yükleme yetkisi gerekir.', 'bilgiport' ); ?></span>
                                <?php endif; ?>
                        </div>

                        <div class="bp-profile-links">
                                <div class="bp-profile-links__head">
                                        <h2>
                                                <?php echo bilgiport_icon( 'link', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                                <?php esc_html_e( 'Sosyal Bağlantılar', 'bilgiport' ); ?>
                                        </h2>
                                        <button type="button" class="bp-profile-links__add" id="bpProfileLinkAdd">
                                                <?php echo bilgiport_icon( 'plus', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                                <?php esc_html_e( 'Sosyal bağlantı ekle', 'bilgiport' ); ?>
                                        </button>
                                </div>

                                <div class="bp-profile-links__list" id="bpProfileLinkList">
                                        <?php foreach ( $user_links as $link ) : ?>
                                                <div class="bp-profile-links__row">
                                                        <input type="text" class="bp-link-label" value="<?php echo esc_attr( $link['label'] ); ?>" placeholder="<?php esc_attr_e( 'Başlık', 'bilgiport' ); ?>" />
                                                        <input type="url" class="bp-link-url" value="<?php echo esc_attr( $link['url'] ); ?>" placeholder="https://" />
                                                        <button type="button" class="bp-profile-links__remove" title="<?php esc_attr_e( 'Kaldır', 'bilgiport' ); ?>"><?php echo bilgiport_icon( 'trash', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
                                                </div>
                                        <?php endforeach; ?>
                                </div>

                                <p class="bp-profile-message" id="bpProfileMessage" role="status" aria-live="polite"></p>
                                <button type="button" class="bp-btn bp-btn--ghost bp-btn--small bp-profile-links__save" id="bpProfileLinksSave"><?php esc_html_e( 'Sosyal bağlantıları kaydet', 'bilgiport' ); ?></button>
                        </div>
                </section>

                <!-- Profil görseli penceresi -->
                <dialog class="bp-profile-dialog" id="bpProfileDialog">
                        <h2><?php esc_html_e( 'Profil görseli', 'bilgiport' ); ?></h2>
                        <p class="bp-profile-dialog__rules"><?php esc_html_e( 'Tam 128×128 px boyutunda olmalıdır; yalnızca animasyonlu GIF, WebP ve JPEG XL (.jxl / .jpxl) kabul edilir.', 'bilgiport' ); ?></p>

                        <div class="bp-profile-tabs" role="tablist">
                                <button type="button" class="bp-profile-tab is-active" data-pane="upload" role="tab" aria-selected="true"><?php esc_html_e( 'Yükle', 'bilgiport' ); ?></button>
                                <button type="button" class="bp-profile-tab" data-pane="library" role="tab" aria-selected="false"><?php esc_html_e( 'Ortam Kütüphanesi', 'bilgiport' ); ?></button>
                        </div>

                        <div class="bp-profile-pane" data-pane="upload">
                                <div class="bp-profile-drop" id="bpProfileDrop" tabindex="0" role="button" aria-label="<?php esc_attr_e( 'Dosya seç veya buraya sürükle', 'bilgiport' ); ?>">
                                        <?php echo bilgiport_icon( 'image', 30 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                        <p><?php esc_html_e( 'Dosya seç veya buraya sürükle', 'bilgiport' ); ?></p>
                                        <input type="file" id="bpProfileFile" accept=".gif,.webp,.jxl,.jpxl,image/gif,image/webp,image/jxl" />
                                </div>
                                <div class="bp-profile-preview" id="bpProfilePreview" hidden>
                                        <img src="" alt="" />
                                        <span></span>
                                </div>
                        </div>

                        <div class="bp-profile-pane" data-pane="library" hidden>
                                <div class="bp-profile-libgrid" id="bpProfileLibGrid">
                                        <p class="bp-profile-libempty"><?php esc_html_e( 'Ortam kütüphanesi yükleniyor…', 'bilgiport' ); ?></p>
                                </div>
                                <div class="bp-profile-dialog__actions">
                                        <button type="button" class="bp-btn bp-btn--accent" id="bpProfileLibUse" disabled><?php esc_html_e( 'Bu görseli kullan', 'bilgiport' ); ?></button>
                                </div>
                        </div>

                        <p class="bp-profile-error" id="bpProfileError" role="alert"></p>

                        <div class="bp-profile-dialog__actions">
                                <button type="button" class="bp-btn bp-btn--ghost" data-dialog-close><?php esc_html_e( 'Kapat', 'bilgiport' ); ?></button>
                        </div>
                </dialog>

                <div class="bp-editor-app" id="bpEditorApp">

                        <!-- Menü çubuğu (Docs esintili) -->
                        <div class="bp-editor-menubar">
                                <details class="bp-menu">
                                        <summary><?php esc_html_e( 'Dosya', 'bilgiport' ); ?></summary>
                                        <div class="bp-menu__list">
                                                <button type="button" data-menu="new"><?php esc_html_e( 'Yeni belge', 'bilgiport' ); ?></button>
                                                <button type="button" data-menu="restore"><?php esc_html_e( 'Yerel taslağı geri yükle', 'bilgiport' ); ?></button>
                                                <button type="button" data-menu="download"><?php esc_html_e( 'HTML olarak indir', 'bilgiport' ); ?></button>
                                                <button type="button" data-menu="print"><?php esc_html_e( 'Yazdır', 'bilgiport' ); ?></button>
                                        </div>
                                </details>
                                <details class="bp-menu">
                                        <summary><?php esc_html_e( 'Düzenle', 'bilgiport' ); ?></summary>
                                        <div class="bp-menu__list">
                                                <button type="button" data-cmd="undo"><?php esc_html_e( 'Geri al', 'bilgiport' ); ?> <kbd>Ctrl+Z</kbd></button>
                                                <button type="button" data-cmd="redo"><?php esc_html_e( 'Yinele', 'bilgiport' ); ?> <kbd>Ctrl+Y</kbd></button>
                                        </div>
                                </details>
                                <details class="bp-menu">
                                        <summary><?php esc_html_e( 'Ekle', 'bilgiport' ); ?></summary>
                                        <div class="bp-menu__list">
                                                <button type="button" data-action="insert-media"><?php esc_html_e( 'Görsel (ortam)', 'bilgiport' ); ?></button>
                                                <button type="button" data-action="link"><?php esc_html_e( 'Bağlantı', 'bilgiport' ); ?> <kbd>Ctrl+K</kbd></button>
                                                <button type="button" data-action="hr"><?php esc_html_e( 'Yatay çizgi', 'bilgiport' ); ?></button>
                                                <button type="button" data-action="table"><?php esc_html_e( 'Tablo (3×3)', 'bilgiport' ); ?></button>
                                                <button type="button" data-action="special"><?php esc_html_e( 'Özel karakterler', 'bilgiport' ); ?></button>
                                        </div>
                                </details>
                                <details class="bp-menu">
                                        <summary><?php esc_html_e( 'Biçim', 'bilgiport' ); ?></summary>
                                        <div class="bp-menu__list">
                                                <button type="button" data-cmd="removeFormat"><?php esc_html_e( 'Biçimlendirmeyi temizle', 'bilgiport' ); ?></button>
                                                <button type="button" data-action="md-help"><?php esc_html_e( 'Markdown kısayolları', 'bilgiport' ); ?></button>
                                        </div>
                                </details>

                                <div class="bp-editor-menubar__spacer"></div>

                                <button type="button" class="bp-editor-addmedia" data-action="insert-media">
                                        <?php echo bilgiport_icon( 'image', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                        <?php esc_html_e( 'Ortam ekle', 'bilgiport' ); ?>
                                </button>

                                <div class="bp-editor-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Düzenleyici görünümü', 'bilgiport' ); ?>">
                                        <button type="button" class="bp-editor-tab is-active" data-tab="visual" role="tab" aria-selected="true"><?php esc_html_e( 'Görsel', 'bilgiport' ); ?></button>
                                        <button type="button" class="bp-editor-tab" data-tab="code" role="tab" aria-selected="false"><?php esc_html_e( 'Kod', 'bilgiport' ); ?></button>
                                </div>
                        </div>

                        <!-- Araç çubuğu 1: blok ve liste biçimleri -->
                        <div class="bp-editor-toolbar">
                                <select data-role="block" aria-label="<?php esc_attr_e( 'Paragraf biçimi', 'bilgiport' ); ?>">
                                        <option value="p"><?php esc_html_e( 'Paragraf', 'bilgiport' ); ?></option>
                                        <option value="h2"><?php esc_html_e( 'Başlık 2', 'bilgiport' ); ?></option>
                                        <option value="h3"><?php esc_html_e( 'Başlık 3', 'bilgiport' ); ?></option>
                                        <option value="h4"><?php esc_html_e( 'Başlık 4', 'bilgiport' ); ?></option>
                                        <option value="blockquote"><?php esc_html_e( 'Alıntı', 'bilgiport' ); ?></option>
                                        <option value="pre"><?php esc_html_e( 'Önceden biçimli', 'bilgiport' ); ?></option>
                                </select>
                                <button type="button" class="bp-tool" data-cmd="bold" title="Kalın (Ctrl+B)"><b>B</b></button>
                                <button type="button" class="bp-tool" data-cmd="italic" title="İtalik (Ctrl+I)"><i>I</i></button>
                                <button type="button" class="bp-tool" data-cmd="underline" title="Altı çizili (Ctrl+U)"><u>U</u></button>
                                <span class="bp-toolbar-sep" aria-hidden="true"></span>
                                <button type="button" class="bp-tool" data-cmd="insertUnorderedList" title="<?php esc_attr_e( 'Madde işaretli liste', 'bilgiport' ); ?>">
                                        <?php echo bilgiport_icon( 'menu', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                </button>
                                <button type="button" class="bp-tool bp-tool--ol" data-cmd="insertOrderedList" title="<?php esc_attr_e( 'Numaralı liste', 'bilgiport' ); ?>">
                                        <?php echo bilgiport_icon( 'menu', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                </button>
                                <button type="button" class="bp-tool" data-action="quote" title="<?php esc_attr_e( 'Alıntı', 'bilgiport' ); ?>">
                                        <?php echo bilgiport_icon( 'message', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                </button>
                                <span class="bp-toolbar-sep" aria-hidden="true"></span>
                                <button type="button" class="bp-tool" data-cmd="justifyLeft" title="<?php esc_attr_e( 'Sola hizala', 'bilgiport' ); ?>"><svg viewBox="0 0 20 20" width="16" height="16" aria-hidden="true"><path fill="currentColor" d="M2 4h16v2H2zM2 9h10v2H2zM2 14h16v2H2z"/></svg></button>
                                <button type="button" class="bp-tool" data-cmd="justifyCenter" title="<?php esc_attr_e( 'Ortala', 'bilgiport' ); ?>"><svg viewBox="0 0 20 20" width="16" height="16" aria-hidden="true"><path fill="currentColor" d="M2 4h16v2H2zM5 9h10v2H5zM2 14h16v2H2z"/></svg></button>
                                <button type="button" class="bp-tool" data-cmd="justifyRight" title="<?php esc_attr_e( 'Sağa hizala', 'bilgiport' ); ?>"><svg viewBox="0 0 20 20" width="16" height="16" aria-hidden="true"><path fill="currentColor" d="M2 4h16v2H2zM8 9h10v2H8zM2 14h16v2H2z"/></svg></button>
                                <button type="button" class="bp-tool" data-cmd="justifyFull" title="<?php esc_attr_e( 'İki yana yasla', 'bilgiport' ); ?>"><svg viewBox="0 0 20 20" width="16" height="16" aria-hidden="true"><path fill="currentColor" d="M2 4h16v2H2zM2 9h16v2H2zM2 14h16v2H2z"/></svg></button>
                                <span class="bp-toolbar-sep" aria-hidden="true"></span>
                                <button type="button" class="bp-tool" data-action="link" title="<?php esc_attr_e( 'Bağlantı (Ctrl+K)', 'bilgiport' ); ?>">
                                        <?php echo bilgiport_icon( 'link', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                </button>
                                <button type="button" class="bp-tool" data-action="table" title="<?php esc_attr_e( 'Tablo (3×3)', 'bilgiport' ); ?>"><svg viewBox="0 0 20 20" width="16" height="16" aria-hidden="true"><path fill="currentColor" d="M2 2h16v16H2V2zm2 2v3h5V4H4zm7 0v3h5V4h-5zM4 9v3h5V9H4zm7 0v3h5V9h-5zM4 13v3h5v-3H4zm7 0v3h5v-3h-5z"/></svg></button>
                                <button type="button" class="bp-tool" data-action="hr" title="<?php esc_attr_e( 'Yatay çizgi', 'bilgiport' ); ?>"><svg viewBox="0 0 20 20" width="16" height="16" aria-hidden="true"><path fill="currentColor" d="M2 9h16v2H2z"/></svg></button>
                        </div>

                        <!-- Araç çubuğu 2: yazı tipi, renk, simge (Docs esintili, ekran görüntüsündeki düzen) -->
                        <div class="bp-editor-toolbar bp-editor-toolbar--font">
                                <select data-role="fontName" aria-label="<?php esc_attr_e( 'Yazı tipi', 'bilgiport' ); ?>">
                                        <option value="Noto Sans" selected>Noto Sans</option>
                                        <option value="Inter">Inter</option>
                                        <option value="Aleo">Aleo</option>
                                        <option value="Open Sans">Open Sans</option>
                                        <option value="Georgia">Georgia</option>
                                        <option value="Times New Roman">Times New Roman</option>
                                        <option value="Arial">Arial</option>
                                        <option value="Verdana">Verdana</option>
                                        <option value="Trebuchet MS">Trebuchet MS</option>
                                        <option value="Courier New">Courier New</option>
                                        <option value="system-ui">Sistem</option>
                                </select>
                                <select data-role="fontSize" aria-label="<?php esc_attr_e( 'Yazı boyutu', 'bilgiport' ); ?>">
                                        <option value="10pt">10pt</option>
                                        <option value="12pt" selected>12pt</option>
                                        <option value="14pt">14pt</option>
                                        <option value="16pt">16pt</option>
                                        <option value="18pt">18pt</option>
                                        <option value="24pt">24pt</option>
                                        <option value="32pt">32pt</option>
                                        <option value="48pt">48pt</option>
                                </select>
                                <input type="color" class="bp-tool bp-tool--color" data-cmd="foreColor" value="#202122" title="<?php esc_attr_e( 'Yazı rengi', 'bilgiport' ); ?>" />
                                <input type="color" class="bp-tool bp-tool--color" data-cmd="hiliteColor" value="#fff59d" title="<?php esc_attr_e( 'Vurgu rengi', 'bilgiport' ); ?>" />
                                <span class="bp-toolbar-sep" aria-hidden="true"></span>
                                <button type="button" class="bp-tool" data-cmd="superscript" title="<?php esc_attr_e( 'Üst simge', 'bilgiport' ); ?>">A<sup>2</sup></button>
                                <button type="button" class="bp-tool" data-cmd="subscript" title="<?php esc_attr_e( 'Alt simge', 'bilgiport' ); ?>">A<sub>2</sub></button>
                                <button type="button" class="bp-tool" data-action="code" title="<?php esc_attr_e( 'Kod (satır içi)', 'bilgiport' ); ?>"><code>&lt;/&gt;</code></button>
                                <button type="button" class="bp-tool" data-cmd="removeFormat" title="<?php esc_attr_e( 'Biçimlendirmeyi temizle', 'bilgiport' ); ?>">
                                        <svg viewBox="0 0 20 20" width="16" height="16" aria-hidden="true"><path fill="currentColor" d="M6 2h8l4 5-6 6v5H8v-5L2 7l4-5zm1.6 2L5 7.4 9.2 12h1.6L15 7.4 12.4 4H7.6z"/></svg>
                                </button>
                                <span class="bp-toolbar-sep" aria-hidden="true"></span>
                                <button type="button" class="bp-tool" data-action="special" title="<?php esc_attr_e( 'Özel karakterler', 'bilgiport' ); ?>">Ω</button>
                                <span class="bp-toolbar-sep" aria-hidden="true"></span>
                                <button type="button" class="bp-tool" data-cmd="undo" title="<?php esc_attr_e( 'Geri al', 'bilgiport' ); ?>"><svg viewBox="0 0 20 20" width="16" height="16" aria-hidden="true"><path fill="currentColor" d="M7 5L3 9l4 4v-3c3 0 5 1 6.5 3.5.4-3.4-1.9-6.2-6.5-6.4V5z"/></svg></button>
                                <button type="button" class="bp-tool" data-cmd="redo" title="<?php esc_attr_e( 'Yinele', 'bilgiport' ); ?>"><svg viewBox="0 0 20 20" width="16" height="16" aria-hidden="true"><path fill="currentColor" d="M13 5l4 4-4 4v-3c-3 0-5 1-6.5 3.5C6.1 10.1 8.4 7.3 13 7.1V5z"/></svg></button>
                                <button type="button" class="bp-tool bp-tool--md" data-action="md-help" title="<?php esc_attr_e( 'Markdown kısayolları', 'bilgiport' ); ?>">M&#8595;</button>
                        </div>

                        <!-- Belge yüzeyi -->
                        <div class="bp-editor-surface">
                                <div id="bpEditorVisual" class="bp-editor-visual" contenteditable="true" spellcheck="true" role="textbox" aria-multiline="true" aria-label="<?php esc_attr_e( 'Belge gövdesi', 'bilgiport' ); ?>">
                                        <p><br /></p>
                                </div>
                                <textarea id="bpEditorCode" class="bp-editor-code" hidden aria-label="<?php esc_attr_e( 'HTML kaynağı', 'bilgiport' ); ?>" spellcheck="false"></textarea>
                        </div>

                        <!-- Durum çubuğu -->
                        <div class="bp-editor-statusbar">
                                <span id="bpEditorWords">0 <?php esc_html_e( 'kelime', 'bilgiport' ); ?></span>
                                <span id="bpEditorChars">0 <?php esc_html_e( 'karakter', 'bilgiport' ); ?></span>
                                <span id="bpEditorLimit" hidden></span>
                                <span class="bp-editor-statusbar__spacer"></span>
                                <span id="bpEditorSaveState"><?php esc_html_e( 'Yerel taslak hazır', 'bilgiport' ); ?></span>
                        </div>

                        <!-- Yayın paneli -->
                        <aside class="bp-editor-publish">
                                <h2><?php esc_html_e( 'Yayınla', 'bilgiport' ); ?></h2>

                                <label for="bpEditorTitle"><?php esc_html_e( 'Başlık', 'bilgiport' ); ?>
                                        <input type="text" id="bpEditorTitle" maxlength="200" placeholder="<?php esc_attr_e( 'Belge başlığı…', 'bilgiport' ); ?>" />
                                </label>

                                <label for="bpEditorType"><?php esc_html_e( 'İçerik türü', 'bilgiport' ); ?>
                                        <select id="bpEditorType">
                                                <option value="post"><?php esc_html_e( 'Madde (ansiklopedi)', 'bilgiport' ); ?></option>
                                                <option value="video"><?php esc_html_e( 'Video', 'bilgiport' ); ?></option>
                                                <option value="photo"><?php esc_html_e( 'Fotoğraf', 'bilgiport' ); ?></option>
                                                <option value="status"><?php esc_html_e( 'Gönderi (sosyal akış)', 'bilgiport' ); ?></option>
                                        </select>
                                </label>

                                <fieldset id="bpEditorCats">
                                        <legend><?php esc_html_e( 'Kategoriler', 'bilgiport' ); ?></legend>
                                        <div class="bp-editor-cats" id="bpEditorCatList"></div>
                                </fieldset>

                                <label for="bpEditorTags"><?php esc_html_e( 'Etiketler', 'bilgiport' ); ?>
                                        <input type="text" id="bpEditorTags" placeholder="<?php esc_attr_e( 'Virgülle ayırın: tarih, coğrafya…', 'bilgiport' ); ?>" />
                                </label>

                                <label for="bpEditorExcerpt"><?php esc_html_e( 'Özet', 'bilgiport' ); ?>
                                        <textarea id="bpEditorExcerpt" rows="2" placeholder="<?php esc_attr_e( 'İsteğe bağlı kısa özet…', 'bilgiport' ); ?>"></textarea>
                                </label>

                                <div id="bpEditorVideoFields" hidden>
                                        <label for="bpEditorVideoUrl"><?php esc_html_e( 'Video adresi (YouTube/Vimeo)', 'bilgiport' ); ?>
                                                <input type="url" id="bpEditorVideoUrl" placeholder="https://www.youtube.com/watch?v=…" />
                                        </label>
                                </div>

                                <div id="bpEditorPhotoFields" hidden>
                                        <label for="bpEditorLicense"><?php esc_html_e( 'Fotoğraf lisansı', 'bilgiport' ); ?>
                                                <select id="bpEditorLicense">
                                                        <option value="CC0"><?php esc_html_e( 'CC0 — Kamu malı', 'bilgiport' ); ?></option>
                                                        <option value="CC BY 4.0"><?php esc_html_e( 'CC BY 4.0 — Atıf gerekli', 'bilgiport' ); ?></option>
                                                        <option value="CC BY-SA 4.0"><?php esc_html_e( 'CC BY-SA 4.0 — Atıf + benzer paylaşım', 'bilgiport' ); ?></option>
                                                        <option value="<?php esc_attr_e( 'Kendi eserim', 'bilgiport' ); ?>"><?php esc_html_e( 'Kendi eserim', 'bilgiport' ); ?></option>
                                                        <option value="<?php esc_attr_e( 'Serbest lisans', 'bilgiport' ); ?>"><?php esc_html_e( 'Serbest lisans', 'bilgiport' ); ?></option>
                                                </select>
                                        </label>
                                </div>

                                <div class="bp-editor-featured">
                                        <span class="bp-editor-featured__label"><?php esc_html_e( 'Öne çıkan görsel', 'bilgiport' ); ?></span>
                                        <div class="bp-editor-featured__preview" id="bpEditorFeaturedPreview"></div>
                                        <div class="bp-editor-featured__actions">
                                                <button type="button" class="bp-btn bp-btn--ghost bp-btn--small" data-action="set-featured"><?php esc_html_e( 'Seç', 'bilgiport' ); ?></button>
                                                <button type="button" class="bp-btn bp-btn--ghost bp-btn--small" data-action="clear-featured" hidden><?php esc_html_e( 'Kaldır', 'bilgiport' ); ?></button>
                                        </div>
                                </div>

                                <div class="bp-editor-actions">
                                        <button type="button" id="bpEditorSaveDraft" class="bp-btn bp-btn--ghost"><?php esc_html_e( 'Taslak kaydet', 'bilgiport' ); ?></button>
                                        <button type="button" id="bpEditorPublish" class="bp-btn bp-btn--accent"><?php esc_html_e( 'Yayınla', 'bilgiport' ); ?></button>
                                </div>

                                <p id="bpEditorMessage" class="bp-editor-message" role="status" aria-live="polite"></p>
                        </aside>
                </div>

                <!-- Özel karakterler -->
                <dialog class="bp-editor-dialog" id="bpEditorSpecialDialog">
                        <h2><?php esc_html_e( 'Özel karakterler', 'bilgiport' ); ?></h2>
                        <div class="bp-editor-chargrid" id="bpEditorChargrid">
                                <?php
                                $chars = array(
                                        'ş', 'ğ', 'ç', 'ö', 'ü', 'İ', 'ı', 'â', 'î', 'û',
                                        'é', 'è', 'ê', 'à', 'ù', 'ñ', 'ß', 'ä', 'å', 'ø',
                                        '«', '»', '“', '”', '‘', '’', '–', '—', '…', '•',
                                        '©', '®', '™', '°', '±', '×', '÷', '≈', '≠', '≤', '≥',
                                        'µ', '£', '¥', '€', '§', '¶', '†', '‡', '¬', '¦',
                                        'α', 'β', 'γ', 'δ', 'ε', 'θ', 'λ', 'μ', 'π', 'σ',
                                        'φ', 'ω', 'Ω', '∑', '√', '∞', '∫', '∂', 'π', 'ø',
                                );
                                foreach ( $chars as $char ) :
                                        ?>
                                        <button type="button" class="bp-char" data-char="<?php echo esc_attr( $char ); ?>"><?php echo esc_html( $char ); ?></button>
                                <?php endforeach; ?>
                        </div>
                        <button type="button" class="bp-btn bp-btn--ghost" data-dialog-close><?php esc_html_e( 'Vazgeç', 'bilgiport' ); ?></button>
                </dialog>

                <!-- Bağlantı ekleme -->
                <dialog class="bp-editor-dialog" id="bpEditorLinkDialog">
                        <h2><?php esc_html_e( 'Bağlantı ekle', 'bilgiport' ); ?></h2>
                        <label for="bpLinkText"><?php esc_html_e( 'Bağlantı metni', 'bilgiport' ); ?>
                                <input type="text" id="bpLinkText" />
                        </label>
                        <label for="bpLinkUrl"><?php esc_html_e( 'Bağlantı adresi', 'bilgiport' ); ?>
                                <input type="url" id="bpLinkUrl" placeholder="https://" />
                        </label>
                        <div class="bp-editor-dialog__actions">
                                <button type="button" class="bp-btn bp-btn--ghost" data-dialog-close><?php esc_html_e( 'Vazgeç', 'bilgiport' ); ?></button>
                                <button type="button" id="bpLinkInsert" class="bp-btn bp-btn--accent"><?php esc_html_e( 'Ekle', 'bilgiport' ); ?></button>
                        </div>
                </dialog>

                <!-- Markdown kılavuzu -->
                <dialog class="bp-editor-dialog" id="bpEditorMdDialog">
                        <h2><?php esc_html_e( 'Markdown kısayolları', 'bilgiport' ); ?></h2>
                        <p><?php esc_html_e( 'Yazarken otomatik dönüşür:', 'bilgiport' ); ?></p>
                        <table>
                                <thead>
                                        <tr><th><?php esc_html_e( 'Yazın', 'bilgiport' ); ?></th><th><?php esc_html_e( 'Sonuç', 'bilgiport' ); ?></th></tr>
                                </thead>
                                <tbody>
                                        <tr><td><code># + boşluk</code></td><td><?php esc_html_e( 'Başlık 2', 'bilgiport' ); ?></td></tr>
                                        <tr><td><code>## + boşluk</code></td><td><?php esc_html_e( 'Başlık 3', 'bilgiport' ); ?></td></tr>
                                        <tr><td><code>**kalın**</code></td><td><?php esc_html_e( 'Kalın metin', 'bilgiport' ); ?></td></tr>
                                        <tr><td><code>*italik*</code> veya <code>_italik_</code></td><td><?php esc_html_e( 'İtalik metin', 'bilgiport' ); ?></td></tr>
                                        <tr><td><code>~~üzeri~~</code></td><td><?php esc_html_e( 'Üstü çizili', 'bilgiport' ); ?></td></tr>
                                        <tr><td><code>`kod`</code></td><td><?php esc_html_e( 'Satır içi kod', 'bilgiport' ); ?></td></tr>
                                        <tr><td><code>- + boşluk</code></td><td><?php esc_html_e( 'Madde işaretli liste', 'bilgiport' ); ?></td></tr>
                                        <tr><td><code>1. + boşluk</code></td><td><?php esc_html_e( 'Numaralı liste', 'bilgiport' ); ?></td></tr>
                                        <tr><td><code>&gt; + boşluk</code></td><td><?php esc_html_e( 'Alıntı bloğu', 'bilgiport' ); ?></td></tr>
                                        <tr><td><code>--- + Enter</code></td><td><?php esc_html_e( 'Yatay çizgi', 'bilgiport' ); ?></td></tr>
                                </tbody>
                        </table>
                        <button type="button" class="bp-btn bp-btn--accent" data-dialog-close><?php esc_html_e( 'Anlaşıldı', 'bilgiport' ); ?></button>
                </dialog>
        <?php endif; ?>
</main>

<?php
get_footer();
