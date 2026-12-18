# BilgiPort — Hibrit Bilgi Portalı Teması

## Gereksinimler

| Bileşen | Sürüm |
| --- | --- |
| WordPress | 7.0 ve üzeri |
| PHP | 8.0 ve üzeri |
| MySQL / MariaDB | standart WP gereksinimleri |

## Kurulum

1. `bilgiport` klasörünü `/wp-content/themes/` altına kopyalayın veya ZIP olarak *Görünüm → Temalar → Yeni ekle → Tema yükle* ile yükleyin.
2. Temayı etkinleştirin. Etkinleştirme sırasında tema otomatik olarak:
   - **Yazım Editörü** sayfasını oluşturur,
   - **BilgiPort** adlı ana menüyü kurup konuma atar,
   - özel içerik tipi arşivleri için kalıcı bağlantıları temizler.
3. *(Önerilir)* Ayarlar → Kalıcı bağlantılar → "Değişiklikleri kaydet" (rewrite kurallarını tazeler).
4. Demo içerik isterseniz `bilgiport-demo-icerik.xml` dosyasını *Araçlar → İçe Aktar → WordPress* ile içe aktarın (wordpress-importer eklentisini kurar).