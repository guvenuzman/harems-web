<?php

namespace Database\Seeders;

use App\Models\Certificate;
use App\Models\Country;
use App\Models\Faq;
use App\Models\Page;
use App\Models\ProductGroup;
use App\Models\SalesChannel;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

/**
 * İlk yayın içeriği. Var olan kayıtlara dokunmaz (slug / iso2 / ad üzerinden kontrol eder),
 * böylece panelde yapılan değişiklikler tekrar çalıştırmada ezilmez.
 */
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->settings();
        $this->collections();
        $this->channels();
        $this->certificates();
        $this->countries();
        $this->faqs();
        $this->pages();
    }

    /** database/seeders/assets içindeki dosyayı public/uploads/<dir> altına kopyalar, yolu döndürür. */
    protected function asset(string $file, string $dir): string
    {
        $target = public_path("uploads/$dir");
        File::ensureDirectoryExists($target);
        if (! File::exists("$target/$file")) {
            File::copy(database_path("seeders/assets/$file"), "$target/$file");
        }

        return "$dir/$file";
    }

    protected function settings(): void
    {
        $defaults = [
            'contact' => [
                'phone' => '(0242) 321 48 35',
                'whatsapp' => '905548829717',
                'email' => 'info@haremskozmetik.com',
                'address' => "Topçular, Aspendos Blv. No:157\n07300 Muratpaşa / Antalya",
                'hours' => ['tr' => 'Pzt–Cuma 09:00–17:00', 'en' => 'Mon–Fri 09:00–17:00 (GMT+3)'],
            ],
            'video' => [
                'mp4' => $this->asset('uretim.mp4', 'video'),
                'poster' => $this->asset('uretim-poster.jpg', 'video'),
                'youtube' => 'https://www.youtube.com/shorts/TTPYhhm4Mso',
            ],
        ];
        foreach ($defaults as $key => $value) {
            if (! Setting::where('key', $key)->exists()) {
                Setting::put($key, $value);
            }
        }
    }

    /** Koleksiyonlar. "woo_category" mağazadaki kategori kısa adlarıdır; panelden kontrol edilmeli. */
    protected function collections(): void
    {
        $items = [
            ['sabunlar', 'sabun,sabunlar', ['tr' => 'Sabunlar', 'en' => 'Soaps'], ['tr' => 'Zeytinyağlı, meyveli ve süngerli', 'en' => 'Olive oil, fruit and sponge soaps']],
            ['cilt-bakim', 'cilt-bakim,serum,serumlar,yuz-bakim', ['tr' => 'Cilt Bakım', 'en' => 'Skin Care'], ['tr' => 'Serum, krem ve maskeler', 'en' => 'Serums, creams and masks']],
            ['sac-bakim', 'sac-bakim,sampuan', ['tr' => 'Saç Bakım', 'en' => 'Hair Care'], ['tr' => 'Şampuan ve saç bakım ürünleri', 'en' => 'Shampoos and hair care']],
            ['gunes', 'gunes,gunes-kremi,gunes-koruyucu', ['tr' => 'Güneş', 'en' => 'Sun Care'], ['tr' => 'Yüksek korumalı losyon ve kremler', 'en' => 'High-protection lotions and creams']],
            ['vucut-bakim', 'vucut-bakim,el-ve-vucut', ['tr' => 'Vücut Bakım', 'en' => 'Body Care'], ['tr' => 'El, vücut ve dekolte kremleri', 'en' => 'Hand, body and décolleté creams']],
            ['bakim-yaglari', 'bakim-yaglari,yag,yaglar', ['tr' => 'Bakım Yağları', 'en' => 'Care Oils'], ['tr' => 'Kantaron, argan ve bitkisel yağlar', 'en' => 'St John\'s wort, argan and botanical oils']],
        ];
        foreach ($items as $i => [$slug, $woo, $name, $summary]) {
            ProductGroup::firstOrCreate(['slug' => $slug], ['woo_category' => $woo, 'name' => $name, 'summary' => $summary, 'sort' => $i]);
        }
    }

    /** Satış kanalları. Logo panelden değiştirilebilir. */
    protected function channels(): void
    {
        if (SalesChannel::exists()) {
            return;
        }
        $items = [
            ['haremsstore.com', config('site.store_url'), 'img/channels/haremsstore.webp'],
            ['Trendyol', 'https://www.trendyol.com/magaza/haremsstore-m-230506', 'img/channels/trendyol.svg'],
            ['Hepsiburada', 'https://www.hepsiburada.com/magaza/haremsstore', 'img/channels/hepsiburada.svg'],
            ['N11', 'https://www.n11.com/', 'img/channels/n11.svg'],
            ['Farmazon', 'https://www.farmazon.com.tr/', 'img/channels/farmazon.svg'],
            ['Rossmann', 'https://www.rossmann.com.tr/', 'img/channels/rossmann.svg'],
        ];
        foreach ($items as $i => [$name, $url, $logo]) {
            SalesChannel::create(['name' => $name, 'url' => $url, 'logo' => $logo, 'sort' => $i]);
        }
    }

    protected function certificates(): void
    {
        $certs = [
            ['iso-22716', ['tr' => 'ISO 22716 GMP', 'en' => 'ISO 22716 GMP']],
            ['gmp-2023', ['tr' => 'GMP 2023', 'en' => 'GMP 2023']],
            ['iso-9001', ['tr' => 'ISO 9001', 'en' => 'ISO 9001']],
            ['helal-kozmetik', ['tr' => 'Helal Kozmetik', 'en' => 'Halal Cosmetics']],
            ['eurofins', ['tr' => 'Eurofins Test Raporu', 'en' => 'Eurofins Test Report']],
            ['ab-marka-tescili', ['tr' => 'AB Marka Tescili', 'en' => 'EU Trademark Registration']],
        ];
        foreach ($certs as $i => [$file, $name]) {
            if (! Certificate::where('image', "certificates/cert-$file.webp")->exists()) {
                Certificate::create(['name' => $name, 'image' => $this->asset("cert-$file.webp", 'certificates'), 'sort' => $i]);
            }
        }
    }

    protected function countries(): void
    {
        $list = [
            'DE' => ['Almanya', 'Germany', 'ألمانيا', 'Германия'],
            'AL' => ['Arnavutluk', 'Albania', 'ألبانيا', 'Албания'],
            'NL' => ['Hollanda', 'Netherlands', 'هولندا', 'Нидерланды'],
            'GB' => ['İngiltere', 'United Kingdom', 'المملكة المتحدة', 'Великобритания'],
            'PL' => ['Polonya', 'Poland', 'بولندا', 'Польша'],
            'RO' => ['Romanya', 'Romania', 'رومانيا', 'Румыния'],
            'RU' => ['Rusya', 'Russia', 'روسيا', 'Россия'],
            'KZ' => ['Kazakistan', 'Kazakhstan', 'كازاخستان', 'Казахстан'],
            'KG' => ['Kırgızistan', 'Kyrgyzstan', 'قيرغيزستان', 'Киргизия'],
            'AE' => ['Birleşik Arap Emirlikleri', 'United Arab Emirates', 'الإمارات العربية المتحدة', 'ОАЭ'],
            'KW' => ['Kuveyt', 'Kuwait', 'الكويت', 'Кувейт'],
            'LB' => ['Lübnan', 'Lebanon', 'لبنان', 'Ливан'],
            'DO' => ['Dominik Cumhuriyeti', 'Dominican Republic', 'جمهورية الدومينيكان', 'Доминиканская Республика'],
        ];
        $i = 0;
        foreach ($list as $iso => [$tr, $en, $ar, $ru]) {
            Country::firstOrCreate(['iso2' => $iso], ['name' => compact('tr', 'en', 'ar', 'ru'), 'sort' => $i++]);
        }
    }

    protected function faqs(): void
    {
        if (Faq::exists()) {
            return;
        }
        $faqs = [
            [['tr' => 'Bayi olmak için hangi şartlar gerekiyor?', 'en' => 'What do I need to become a dealer?'],
                ['tr' => '<p>Vergi levhası olan eczane, kozmetik mağazası, ecza deposu ve toptancılarla çalışıyoruz. Formu doldurduktan sonra satış ekibimiz sizi arayıp çalışma koşullarını paylaşır.</p>',
                    'en' => '<p>We work with registered pharmacies, cosmetics stores, pharmaceutical warehouses and wholesalers. After you submit the form, our sales team will call you and share the terms.</p>']],
            [['tr' => 'Başvuruma ne zaman dönüş yapılır?', 'en' => 'When will I hear back?'],
                ['tr' => '<p>Başvurular iş günlerinde incelenir. Ekibimiz en kısa sürede telefon ya da e-postayla size ulaşır.</p>',
                    'en' => '<p>Applications are reviewed on working days. Our team will contact you by phone or email as soon as possible.</p>']],
            [['tr' => 'Ürünleri tek tek satın alabilir miyim?', 'en' => 'Can I buy single products?'],
                ['tr' => '<p>Bireysel alışveriş için online mağazamızı ya da Trendyol mağazamızı kullanabilirsiniz. Bayilik başvurusu toplu alım yapan işletmeler içindir.</p>',
                    'en' => '<p>For personal purchases, please use our online store or our Trendyol store. The dealer application is for businesses buying in bulk.</p>']],
            [['tr' => 'Yurt dışından bayilik yapabilir miyim?', 'en' => 'Can I become a dealer outside Türkiye?'],
                ['tr' => '<p>Yurt dışındaki firmalar için ayrı bir distribütörlük başvuru formumuz var.</p>',
                    'en' => '<p>We have a separate distributorship application form for companies outside Türkiye.</p>']],
        ];
        foreach ($faqs as $i => [$q, $a]) {
            Faq::create(['question' => $q, 'answer' => $a, 'sort' => $i]);
        }
    }

    protected function pages(): void
    {
        // Sabit sayfaların düzenlenebilir metinleri. Boş alanda şablondaki varsayılan metin görünür.
        Page::firstOrCreate(['slug' => 'markamiz'], ['title' => ['tr' => 'Kendi tesisimizde, kendi formülümüzle', 'en' => 'Made in our own facility, to our own formulas'], 'sort' => 0]);
        Page::firstOrCreate(['slug' => 'bayilik'], ['title' => ['tr' => 'Harem\'s bayisi olun', 'en' => 'Become a Harem\'s dealer'], 'sort' => 1]);
        Page::firstOrCreate(['slug' => 'distributorluk'], ['title' => ['tr' => 'Harem\'s distribütörü olun', 'en' => 'Become a Harem\'s distributor'], 'sort' => 2]);

        // Hukuki metinler taslak olarak, yayında değil: hukuk kontrolünden sonra panelden yayına alınmalı.
        Page::firstOrCreate(['slug' => 'kvkk'], [
            'title' => ['tr' => 'KVKK Aydınlatma Metni', 'en' => 'Privacy Notice'],
            'body' => ['tr' => '<p>[Taslak: Bu metin hukuk danışmanınız tarafından hazırlanıp buraya eklenmelidir.]</p>', 'en' => '<p>[Draft: to be provided by your legal adviser.]</p>'],
            'is_active' => false, 'sort' => 10,
        ]);
        Page::firstOrCreate(['slug' => 'cerez-politikasi'], [
            'title' => ['tr' => 'Çerez Politikası', 'en' => 'Cookie Policy'],
            'body' => ['tr' => '<p>Bu site yalnızca çalışması için zorunlu oturum ve güvenlik çerezlerini kullanır. Reklam ya da takip çerezi kullanılmaz.</p>', 'en' => '<p>This site only uses session and security cookies that are strictly necessary for it to work. No advertising or tracking cookies are used.</p>'],
            'sort' => 11,
        ]);
    }
}
