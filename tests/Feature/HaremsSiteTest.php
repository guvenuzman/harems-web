<?php

namespace Tests\Feature;

use App\Mail\SubmissionAutoReply;
use App\Mail\SubmissionReceived;
use App\Models\Product;
use App\Models\Submission;
use App\Models\User;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class HaremsSiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['site.brand' => 'harems', 'site.store_url' => 'https://store.test', 'site.excluded_category_slugs' => ['hamam-spa-sauna-wellness-urunleri']]);
        $this->seed(ContentSeeder::class);
    }

    /** Store API'nin döndürdüğü biçimde örnek ürün. */
    protected function wooProduct(int $id, string $name, string $cat, bool $stock = true): array
    {
        return [
            'id' => $id, 'name' => $name, 'slug' => "urun-$id", 'permalink' => "https://store.test/urun/urun-$id/",
            'short_description' => '<p>Kısa &amp; öz</p>', 'is_in_stock' => $stock,
            'prices' => ['price' => '19900', 'regular_price' => '19900', 'currency_code' => 'TRY', 'currency_minor_unit' => 2, 'currency_prefix' => '₺ ', 'currency_suffix' => ''],
            'images' => [['src' => "https://store.test/img/$id.jpg"]],
            'categories' => [['id' => 1, 'name' => ucfirst($cat), 'slug' => $cat, 'link' => "https://store.test/urunlerimiz/$cat/"]],
        ];
    }

    protected function fakeStore(array $productPages): void
    {
        Http::fake(function ($request) use (&$productPages) {
            if (str_contains($request->url(), '/products/categories')) {
                return Http::response([
                    ['id' => 1, 'name' => 'Sabun', 'slug' => 'sabun', 'parent' => 0, 'count' => 1, 'permalink' => 'https://store.test/urunlerimiz/sabun/', 'image' => null],
                    ['id' => 2, 'name' => 'Serum', 'slug' => 'serum', 'parent' => 0, 'count' => 1, 'permalink' => 'https://store.test/urunlerimiz/serum/', 'image' => null],
                ]);
            }
            $page = array_shift($productPages) ?? [];

            return Http::response($page, 200, ['X-WP-TotalPages' => '1']);
        });
    }

    public function test_pages_render_in_both_languages(): void
    {
        foreach (['/', '/urunler', '/markamiz', '/nereden-alinir', '/dunyada-harems', '/bayilik', '/distributorluk', '/iletisim',
            '/en', '/en/products', '/en/our-brand', '/en/where-to-buy', '/en/harems-worldwide', '/en/dealership', '/en/distributorship', '/en/contact',
            '/ru', '/ru/products', '/ru/our-brand', '/ru/where-to-buy', '/ru/harems-worldwide', '/ru/dealership', '/ru/distributorship', '/ru/contact',
            '/ar', '/ar/products', '/ar/our-brand', '/ar/where-to-buy', '/ar/harems-worldwide', '/ar/dealership', '/ar/distributorship', '/ar/contact'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/')->assertSee('Sultanların güzelliğini, Torosların doğallığı ile keşfedin.')
            ->assertSee('data-hero-slider', false)
            ->assertSee('banner-1.webp', false)
            ->assertSee('Zeytinyağı Koleksiyonu')
            ->assertSee('Pure Care şampuanlar')
            ->assertSee('https://www.haremsstore.com/urunlerimiz/sac-bakim/sampuan/', false)
            ->assertSee('fetchpriority="high"', false)
            ->assertDontSee('hero-frame', false)
            ->assertDontSee('wp-content/uploads/2026/10/sungerli-sabunlar.png', false);
        $this->get('/ar')->assertSee('data-hero-slider', false)->assertSee('الشريحة التالية');
        $this->get('/ru')->assertSee('lang="ru"', false)->assertSee('Продукция')->assertSee('>TR<', false)->assertSee('>EN<', false)->assertSee('>RU<', false)->assertSee('>AR<', false);
        $this->get('/ar')->assertSee('lang="ar"', false)->assertSee('dir="rtl"', false)->assertSee('المنتجات')->assertSee('noto-naskh-arabic', false);
        $this->get('/')->assertSee('hreflang="ru"', false)->assertSee('hreflang="ar"', false);
        foreach (['/', '/en', '/ru', '/ar'] as $url) {
            $this->get($url)
                ->assertSee('https://www.instagram.com/haremskozmetik/', false)
                ->assertSee('https://www.facebook.com/harotkozmetik', false)
                ->assertSee('aria-label="Instagram"', false)
                ->assertSee('aria-label="Facebook"', false)
                ->assertSee('target="_blank"', false)
                ->assertSee('rel="noopener"', false)
                ->assertSee('"sameAs":["https://www.instagram.com/haremskozmetik/","https://www.facebook.com/harotkozmetik"]', false);
        }
        $this->get('/ar')->assertSee('dir="rtl"', false)->assertSee('social-header', false);
        $this->get('/urunler/yok-boyle')->assertNotFound();
        $this->get('/sitemap.xml')->assertOk()->assertSee('/en/distributorship')->assertSee('/ru/distributorship')->assertSee('/ar/distributorship')->assertSee('/kvkk')->assertSee('/cerez-politikasi');
        $this->get('/kvkk')->assertOk()->assertSee('Harems Kozmetik Pazarlama Ltd. Şti.')->assertSee('Son güncelleme: 29.12.2026')->assertSee('Topçular, Aspendos Blv. No:157')->assertSee('info@haremskozmetik.com')->assertDontSee('[[CONTACT_ADDRESS]]')->assertDontSee('MERSIS');
        $this->get('/cerez-politikasi')->assertOk()->assertSee('harems-kozmetik-session')->assertSee('XSRF-TOKEN')->assertSee('Son güncelleme: 29.12.2026');
        $this->get('/')->assertSee('KVKK Aydınlatma Metni')->assertSee('Çerez Politikası');
        $this->get('/bayilik')->assertSee('Aydınlatma metnini okudum.')->assertSee('/kvkk', false)->assertSee('/cerez-politikasi', false);
        $this->get('/en/kvkk')->assertOk()->assertSee('the Turkish text prevails');
        $this->get('/ru/cerez-politikasi')->assertOk()->assertSee('турецкого уведомления');
        $this->get('/ar/kvkk')->assertOk()->assertSee('النص التركي');
        $this->get('/nereden-alinir')->assertOk()
            ->assertSee('Rossmann')
            ->assertSee('/img/channels/rossmann.svg', false)
            ->assertSee('https://www.rossmann.com.tr/', false)
            ->assertSee('https://www.hepsiburada.com/magaza/haremsstore', false)
            ->assertSee('https://www.trendyol.com/magaza/haremsstore-m-230506', false)
            ->assertDontSee('Gratis')
            ->assertDontSee('Eczaneler');
        $this->get('/')->assertSee('/img/channels/trendyol.svg', false)->assertDontSee('Gratis');
        $this->get('/en/where-to-buy')->assertSee('In stores and online')->assertSee('Rossmann');
        $this->get('/ar/where-to-buy')->assertSee('Rossmann')->assertDontSee('Gratis');
    }

    public function test_store_sync_imports_products_prices_and_categories_and_keeps_panel_choices(): void
    {
        $this->fakeStore([
            [$this->wooProduct(11, 'Nar Sabunu', 'sabun'), $this->wooProduct(12, 'C Vitamini Serumu', 'serum', false)],
            [$this->wooProduct(11, 'Nar Sabunu 100 g', 'sabun')],
        ]);

        $this->artisan('store:sync')->assertSuccessful();
        $this->assertSame(2, Product::count());
        $p = Product::where('woo_id', 11)->first();
        $this->assertSame('Nar Sabunu', $p->name['tr']);
        $this->assertSame('Kısa & öz', $p->short_description['tr']);
        $this->assertSame(19900, $p->price);
        $this->assertSame('₺ 199,00', $p->priceLabel());

        // Panel seçimi ve çeviri ikinci eşitlemede korunur; mağazadan kalkan ürün silinir.
        $p->update(['is_featured' => true, 'name' => ['tr' => 'Nar Sabunu', 'en' => 'Pomegranate Soap']]);
        $this->artisan('store:sync')->assertSuccessful();
        $p->refresh();
        $this->assertTrue($p->is_featured);
        $this->assertSame('Nar Sabunu 100 g', $p->name['tr']);
        $this->assertSame('Pomegranate Soap', $p->name['en']);
        $this->assertSame(1, Product::count());

        // Kategori süzgeci mağaza grubuna göre çalışır; kart tam ürün adresine gider.
        $this->get('/')->assertSee('Ürün Kategorilerimiz')->assertSee('Sabunlar')->assertSee('Katı Sabunlar - Süngerli Sabunlar')->assertSee('https://store.test/urunlerimiz/sabun/', false)->assertDontSee('Nar Sabunu 100 g')->assertDontSee('Öne çıkanlar')->assertDontSee('Mağazadaki kategoriler');
        $this->get('/en')->assertSee('Our Product Categories')->assertSee('Soaps')->assertSee('Bar soaps - sponge soaps');
        $this->get('/ru')->assertSee('Наши категории')->assertSee('Мыло')->assertSee('Твёрдое мыло', false);
        $this->get('/ru/products')->assertSee('Pomegranate Soap')->assertSee('Sabun');
        $this->get('/ar/products')->assertSee('Pomegranate Soap')->assertSee('Sabun')->assertDontSee('صابون الرمان');
        $this->get('/urunler')->assertSee('Nar Sabunu 100 g')->assertSee('₺ 199,00')->assertSee('https://store.test/urun/urun-11/', false);
        $this->get('/urunler/sabun')->assertSee('Nar Sabunu 100 g')->assertSee('https://store.test/urunlerimiz/sabun/', false);
        $this->get('/urunler/serum')->assertDontSee('Nar Sabunu');
        $this->get('/urunler/sabunlar')->assertNotFound();
        $this->get('/en/products')->assertSee('Pomegranate Soap');
        $this->get('/urunler')->assertDontSee('utm_source', false);
    }

    public function test_home_hides_configured_category_tile_but_products_page_keeps_it(): void
    {
        Http::fake(function ($request) {
            if (str_contains($request->url(), '/products/categories')) {
                return Http::response([
                    ['id' => 39, 'name' => 'Saç Bakım', 'slug' => 'sac-bakim', 'parent' => 0, 'count' => 1, 'permalink' => 'https://store.test/urunlerimiz/sac-bakim/', 'image' => null],
                    ['id' => 42, 'name' => 'Sakal Bıyık Bakım', 'slug' => 'sakal-biyik-bakim', 'parent' => 0, 'count' => 1, 'permalink' => 'https://store.test/urunlerimiz/sakal-biyik-bakim/', 'image' => null],
                ]);
            }
            $hair = $this->wooProduct(31, 'Saç Serumu', 'sac-bakim');
            $beard = $this->wooProduct(32, 'Sakal Serumu', 'sakal-biyik-bakim');

            return Http::response([$hair, $beard], 200, ['X-WP-TotalPages' => '1']);
        });

        $this->artisan('store:sync')->assertSuccessful();
        $this->get('/')->assertSee('Saç Bakım Ürünleri')->assertSee('Şampuanlar - Saç Serumları &amp; Yağları', false)->assertSee('https://store.test/urunlerimiz/sac-bakim/', false)->assertDontSee('Sakal Bıyık Bakım')->assertDontSee('1 ürün');
        $this->get('/urunler')->assertSee('Sakal Bıyık Bakım')->assertSee('Sakal Serumu');
        $this->get('/en')->assertSee('Hair Care Products')->assertSee('Shampoos - hair serums &amp; oils', false)->assertDontSee('Sakal Bıyık Bakım');
    }

    public function test_excluded_store_category_and_its_products_stay_off_the_site(): void
    {
        Http::fake(function ($request) {
            if (str_contains($request->url(), '/products/categories')) {
                return Http::response([
                    ['id' => 1, 'name' => 'Sabun', 'slug' => 'sabun', 'parent' => 0, 'count' => 1, 'permalink' => 'https://store.test/urunlerimiz/sabun/', 'image' => null],
                    ['id' => 29, 'name' => 'Hamam Spa Sauna Wellness Ürünleri', 'slug' => 'hamam-spa-sauna-wellness-urunleri', 'parent' => 0, 'count' => 1, 'permalink' => 'https://store.test/urunlerimiz/hamam-spa-sauna-wellness-urunleri/', 'image' => null],
                    ['id' => 30, 'name' => 'Hamam Ürünleri', 'slug' => 'hamam-urunleri', 'parent' => 29, 'count' => 1, 'permalink' => 'https://store.test/urunlerimiz/hamam-spa-sauna-wellness-urunleri/hamam-urunleri/', 'image' => null],
                ]);
            }

            $soap = $this->wooProduct(11, 'Nar Sabunu', 'sabun');
            $hamam = $this->wooProduct(21, 'Hamam Kesesi', 'hamam-urunleri');
            $hamam['categories'] = [
                ['id' => 29, 'name' => 'Hamam Spa Sauna Wellness Ürünleri', 'slug' => 'hamam-spa-sauna-wellness-urunleri', 'link' => 'https://store.test/urunlerimiz/hamam-spa-sauna-wellness-urunleri/'],
                ['id' => 30, 'name' => 'Hamam Ürünleri', 'slug' => 'hamam-urunleri', 'link' => 'https://store.test/urunlerimiz/hamam-spa-sauna-wellness-urunleri/hamam-urunleri/'],
            ];

            return Http::response([$soap, $hamam], 200, ['X-WP-TotalPages' => '1']);
        });

        $this->artisan('store:sync')->assertSuccessful();
        $this->get('/')->assertSee('Sabun')->assertDontSee('Hamam Spa Sauna')->assertDontSee('Hamam Kesesi');
        $this->get('/urunler')->assertSee('Nar Sabunu')->assertDontSee('Hamam Kesesi')->assertDontSee('Hamam Spa Sauna');
        $this->get('/urunler/hamam-spa-sauna-wellness-urunleri')->assertNotFound();
        $this->get('/urunler/hamam-urunleri')->assertNotFound();
        $this->get('/sitemap.xml')->assertDontSee('hamam-spa-sauna-wellness-urunleri')->assertDontSee('hamam-urunleri');
    }

    public function test_scheduled_sync_skips_until_seventy_two_hours_pass(): void
    {
        \App\Models\Setting::put('store_sync', ['at' => now()->subHours(12)->toIso8601String(), 'count' => 1]);
        Http::fake(fn () => Http::response('beklenmeyen', 500));
        $this->artisan('store:sync --if-due')->expectsOutputToContain('atlandı')->assertSuccessful();
        Http::assertNothingSent();

        $this->travel(61)->hours();
        Http::swap(new \Illuminate\Http\Client\Factory);
        Http::fake(function ($request) {
            if (str_contains($request->url(), '/products/categories')) {
                return Http::response([
                    ['id' => 1, 'name' => 'Sabun', 'slug' => 'sabun', 'parent' => 0, 'count' => 1, 'permalink' => 'https://store.test/urunlerimiz/sabun/', 'image' => null],
                ]);
            }

            return Http::response([$this->wooProduct(11, 'Nar Sabunu', 'sabun')], 200, ['X-WP-TotalPages' => '1']);
        });
        $this->artisan('store:sync --if-due')->assertSuccessful();
        $this->assertSame(1, Product::count());
    }

    public function test_russian_and_arabic_fall_back_to_english_admin_content(): void
    {
        $page = \App\Models\Page::bySlug('markamiz');
        $page->update(['title' => ['tr' => 'Markamız', 'en' => 'Our brand story']]);

        $this->get('/ru/our-brand')->assertSee('Our brand story')->assertDontSee('Markamız');
        $this->get('/ar/our-brand')->assertSee('Our brand story');
    }

    public function test_failed_sync_keeps_existing_products(): void
    {
        Product::create(['woo_id' => 5, 'slug' => 'x', 'name' => ['tr' => 'Eski'], 'permalink' => 'https://store.test/x']);
        Http::fake(['store.test/*' => Http::response('hata', 500)]);
        $this->artisan('store:sync')->assertFailed();
        $this->assertSame(1, Product::count());
    }

    public function test_dealer_form(): void
    {
        Mail::fake();
        $this->from('/bayilik')->post('/bayilik', ['company' => 'X'])->assertSessionHasErrors(['tax_no', 'store_type', 'kvkk']);
        $this->from('/ru/dealership')->followingRedirects()->post('/ru/dealership', ['company' => 'X'])
            ->assertSee('Поле Налоговая инспекция обязательно.', false)
            ->assertDontSee('alanı zorunludur', false);
        $this->from('/ar/dealership')->followingRedirects()->post('/ar/dealership', ['company' => 'X'])
            ->assertSee('حقل مكتب الضرائب مطلوب.', false)
            ->assertDontSee('alanı zorunludur', false);
        $this->from('/bayilik')->post('/bayilik', [
            'company' => 'Şifa Eczanesi', 'tax_office' => 'Muratpaşa', 'tax_no' => '123 456 7890', 'name' => 'Ali Veli',
            'phone' => '05550000000', 'email' => 'ali@example.com', 'city' => 'İzmir', 'store_type' => 'pharmacy', 'kvkk' => '1',
        ])->assertRedirect();
        $s = Submission::sole();
        $this->assertSame('dealer', $s->type);
        $this->assertSame('1234567890', $s->data['tax_no']);
        Mail::assertSent(SubmissionReceived::class);
        Mail::assertSent(SubmissionAutoReply::class);
    }

    public function test_distributor_form_in_english(): void
    {
        Mail::fake();
        $this->from('/en/distributorship')->post('/en/distributorship', [
            'company' => 'Gulf Trading', 'company_type' => 'distributor', 'name' => 'Sara', 'email' => 'sara@example.com',
            'phone' => '+971500000000', 'country' => 'United Arab Emirates', 'kvkk' => '1',
        ])->assertRedirect();
        $s = Submission::sole();
        $this->assertSame(['distributor', 'en'], [$s->type, $s->locale]);
        Mail::assertSent(SubmissionAutoReply::class, fn ($m) => $m->locale === 'en');
    }

    public function test_admin_sections(): void
    {
        $this->actingAs(User::factory()->create());
        foreach (['/admin', '/admin/products', '/admin/product-groups', '/admin/sales-channels', '/admin/submissions', '/admin/site-settings'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/admin/client-references')->assertForbidden();
    }
}
