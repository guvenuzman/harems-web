<?php

return [
    // Sitenin markası: 'harot' veya 'harems'. Ön yüz şablonu ve varsayılanlar buna göre seçilir.
    'brand' => env('SITE_BRAND', 'harems'),

    // Desteklenen tüm diller. Yayında olanlar SITE_LOCALES ile seçilir (örn. "tr,en" sonra "tr,en,ar,ru").
    'locales' => [
        'tr' => ['name' => 'Türkçe', 'short' => 'TR', 'dir' => 'ltr'],
        'en' => ['name' => 'English', 'short' => 'EN', 'dir' => 'ltr'],
        'ar' => ['name' => 'العربية', 'short' => 'AR', 'dir' => 'rtl'],
        'ru' => ['name' => 'Русский', 'short' => 'RU', 'dir' => 'ltr'],
    ],

    'enabled_locales' => array_values(array_filter(explode(',', env('SITE_LOCALES', 'tr,en,ru,ar')))),

    'default_locale' => 'tr',

    // Form bildirimlerinin varsayılan alıcısı (panelden değiştirilebilir).
    'form_recipient' => env('SITE_FORM_RECIPIENT', 'info@haremskozmetik.com'),

    // Dile göre çevrilen adres parçaları. AR ve RU, İngilizce adresleri kullanır.
    'slugs' => [
        'products' => ['tr' => 'urunler', 'en' => 'products'],
        'brand' => ['tr' => 'markamiz', 'en' => 'our-brand'],
        'stores' => ['tr' => 'nereden-alinir', 'en' => 'where-to-buy'],
        'world' => ['tr' => 'dunyada-harems', 'en' => 'harems-worldwide'],
        'dealer' => ['tr' => 'bayilik', 'en' => 'dealership'],
        'distributor' => ['tr' => 'distributorluk', 'en' => 'distributorship'],
        'contact' => ['tr' => 'iletisim', 'en' => 'contact'],
    ],

    // Ürün vitrini bu WooCommerce mağazasından çekilir (Store API, anahtar gerekmez).
    'store_url' => rtrim(env('SITE_STORE_URL', 'https://haremsstore.com'), '/'),

    // Sitede gösterilmeyen mağaza kategorileri. Alt kategoriler de gizlenir.
    'excluded_category_slugs' => array_values(array_filter(array_map('trim', explode(',', env('SITE_EXCLUDED_CATEGORY_SLUGS', 'hamam-spa-sauna-wellness-urunleri'))))),

    // Ana sayfa kategori kutuları. "home" false ise kutu yalnızca ana sayfada gizlenir.
    // Etiket veya alt yazı yoksa mağazadaki kategori adı kullanılır.
    'home_category_tiles' => [
        'cilt-bakim-urunleri' => [
            'home' => true,
            'label' => ['tr' => 'Cilt Bakım', 'en' => 'Skin Care', 'ru' => 'Уход за кожей', 'ar' => 'العناية بالبشرة'],
            'subtitle' => ['tr' => 'Profesyonel Ürünler, Yağlar, Serumlar, Kremler', 'en' => 'Professional products, oils, serums, creams', 'ru' => 'Профессиональный уход, масла, сыворотки, кремы', 'ar' => 'منتجات احترافية، زيوت، سيرومات، كريمات'],
        ],
        'sabun' => [
            'home' => true,
            'label' => ['tr' => 'Sabunlar', 'en' => 'Soaps', 'ru' => 'Мыло', 'ar' => 'الصابون'],
            'subtitle' => ['tr' => 'Katı Sabunlar - Süngerli Sabunlar', 'en' => 'Bar soaps - sponge soaps', 'ru' => 'Твёрдое мыло — мыло с губкой', 'ar' => 'صابون صلب - صابون بإسفنجة'],
        ],
        'sac-bakim' => [
            'home' => true,
            'label' => ['tr' => 'Saç Bakım Ürünleri', 'en' => 'Hair Care Products', 'ru' => 'Уход за волосами', 'ar' => 'العناية بالشعر'],
            'subtitle' => ['tr' => 'Şampuanlar - Saç Serumları & Yağları', 'en' => 'Shampoos - hair serums & oils', 'ru' => 'Шампуни — сыворотки и масла для волос', 'ar' => 'شامبو - سيرومات وزيوت الشعر'],
        ],
        'vucut-bakim-urunleri' => [
            'home' => true,
            'label' => ['tr' => 'Vücut Bakım', 'en' => 'Body Care', 'ru' => 'Уход за телом', 'ar' => 'العناية بالجسم'],
            'subtitle' => ['tr' => 'El ve Vücut Kremleri, Ayak Bakım, İntim ve Masaj Yağları', 'en' => 'Hand and body creams, foot care, intimate care and massage oils', 'ru' => 'Кремы для рук и тела, уход за стопами, интимный уход и массажные масла', 'ar' => 'كريمات اليدين والجسم، العناية بالقدمين، العناية الحميمة وزيوت التدليك'],
        ],
        'sakal-biyik-bakim' => [
            'home' => false,
        ],
    ],

    // Ana sayfa kampanya slaytları. Panelde slayt yoksa bunlar gösterilir.
    'hero_slides' => [
        ['image' => 'img/hero/banner-1.webp', 'image_mobile' => 'img/hero/banner-1-m.webp', 'url' => 'https://www.haremsstore.com/?s=zeytinya%C4%9F%C4%B1&post_type=product', 'alt' => 'Zeytinyağı Koleksiyonu'],
        ['image' => 'img/hero/banner-2.webp', 'image_mobile' => 'img/hero/banner-2-m.webp', 'image_wide' => 'img/hero/banner-2-2560.webp', 'url' => 'https://www.haremsstore.com/urunlerimiz/cilt-bakim-urunleri/cilt-bakim-yaglari/', 'alt' => 'Pure Care bakım yağları: Eros, Gold, Keratin, Pomegranate'],
        ['image' => 'img/hero/banner-3.webp', 'image_mobile' => 'img/hero/banner-3-m.webp', 'url' => 'https://www.haremsstore.com/?s=nar&post_type=product', 'alt' => 'Nar Özlü Bakım Koleksiyonu'],
        ['image' => 'img/hero/banner-4.webp', 'image_mobile' => 'img/hero/banner-4-m.webp', 'url' => 'https://www.haremsstore.com/?s=argan&post_type=product', 'alt' => 'Argan Yağı Koleksiyonu'],
        ['image' => 'img/hero/banner-5.webp', 'image_mobile' => 'img/hero/banner-5-m.webp', 'url' => 'https://www.haremsstore.com/?s=g%C3%BCl&post_type=product', 'alt' => 'Rose Skin Care Collection'],
        ['image' => 'img/hero/banner-6.webp', 'image_mobile' => 'img/hero/banner-6-m.webp', 'url' => 'https://www.haremsstore.com/?s=e%C5%9Fek+s%C3%BCt%C3%BC&post_type=product', 'alt' => 'Donkey Milk Skin Care Collection'],
        ['image' => 'img/hero/banner-7.webp', 'image_mobile' => 'img/hero/banner-7-m.webp', 'url' => 'https://www.haremsstore.com/urunlerimiz/cilt-bakim-urunleri/yuz-bakim-kremleri/', 'alt' => 'Face & Decollete Cream'],
        ['image' => 'img/hero/banner-8.webp', 'image_mobile' => 'img/hero/banner-8-m.webp', 'url' => 'https://www.haremsstore.com/urunlerimiz/sac-bakim/sampuan/', 'alt' => 'Pure Care şampuanlar'],
    ],

    // Panelde sosyal adres yoksa bunlar gösterilir. Facebook, Harot ile aynı sayfadır.
    'social' => [
        'instagram' => 'https://www.instagram.com/haremskozmetik/',
        'facebook' => 'https://www.facebook.com/harotkozmetik',
    ],

    // Yüklenen dosyalar için public/uploads (cPanel'de symlink gerekmez).
    'upload_disk' => 'uploads',
];
