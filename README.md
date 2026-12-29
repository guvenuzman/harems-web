# Harem's Kozmetik web sitesi

Laravel 13 + Filament 5 ile yazılmış kurumsal site ve yönetim paneli. Harot Kozmetik sitesiyle aynı çekirdek, ama ayrı kurulum, ayrı veritabanı ve ayrı panel.

- Ön yüz: TR (kök), EN (`/en`), RU (`/ru`), AR (`/ar`, sağdan sola). `SITE_LOCALES` ile seçilir.
- Ürün vitrini: `SITE_STORE_URL` mağazasının (haremsstore.com) WooCommerce Store API'sinden çekilir (`php artisan store:sync`). Ad, görsel, kategori ve varsa fiyat alınır. Ana sayfa kategorileri, ürünler sayfası ürünleri gösterir. Kartlar ilgili ürün veya kategori sayfasına gider. `SITE_EXCLUDED_CATEGORY_SLUGS` ile kategori gizlenir. Zamanlayıcı her gece 03:15 Europe/Istanbul'da `store:sync --if-due` çalıştırır; son başarılı eşitlemeden 72 saat geçmediyse mağazaya gitmez. Canlıda cron her dakika `php artisan schedule:run` çalıştırmalıdır.
- Formlar: yurt içi bayilik (`/bayilik`) ve uluslararası distribütörlük (`/distributorluk`); kayıt panelde, bildirim e-postası ve otomatik yanıt.
- Panel: `/admin` (ürünler, koleksiyonlar, satış kanalları, sertifikalar, ülkeler, SSS, başvurular, site ayarları).
- Derleme (npm/Vite) gerekmez: stiller `public/css`, betik `public/js`.

## Gereksinimler

PHP 8.3 veya üstü (cPanel > MultiPHP Manager), MySQL 5.7+ / MariaDB 10.3+, PHP eklentileri: intl, mbstring, pdo_mysql, fileinfo, gd, zip. Zamanlanmış görev (cron): her dakika `php artisan schedule:run`.

## Yerelde çalıştırma

```bash
composer install
cp .env.example .env   # APP_ENV=local, DB_CONNECTION=sqlite yapın
php artisan key:generate
php artisan migrate --seed
php artisan store:sync
php artisan serve
php artisan test
```
