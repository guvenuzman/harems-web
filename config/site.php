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

    'enabled_locales' => array_filter(explode(',', env('SITE_LOCALES', 'tr,en'))),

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
            'label' => ['tr' => 'Cilt Bakım', 'en' => 'Skin Care'],
            'subtitle' => ['tr' => 'Profesyonel Ürünler, Yağlar, Serumlar, Kremler', 'en' => 'Professional products, oils, serums, creams'],
        ],
        'sabun' => [
            'home' => true,
            'label' => ['tr' => 'Sabunlar', 'en' => 'Soaps'],
            'subtitle' => ['tr' => 'Katı Sabunlar - Süngerli Sabunlar', 'en' => 'Bar soaps - sponge soaps'],
        ],
        'sac-bakim' => [
            'home' => true,
            'label' => ['tr' => 'Saç Bakım Ürünleri', 'en' => 'Hair Care Products'],
            'subtitle' => ['tr' => 'Şampuanlar - Saç Serumları & Yağları', 'en' => 'Shampoos - hair serums & oils'],
        ],
        'vucut-bakim-urunleri' => [
            'home' => true,
            'label' => ['tr' => 'Vücut Bakım', 'en' => 'Body Care'],
            'subtitle' => ['tr' => 'El ve Vücut Kremleri, Ayak Bakım, İntim ve Masaj Yağları', 'en' => 'Hand and body creams, foot care, intimate care and massage oils'],
        ],
        'sakal-biyik-bakim' => [
            'home' => false,
        ],
    ],

    // Yüklenen dosyalar için public/uploads (cPanel'de symlink gerekmez).
    'upload_disk' => 'uploads',
];
