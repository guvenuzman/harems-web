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
        config(['site.brand' => 'harems', 'site.store_url' => 'https://store.test']);
        $this->seed(ContentSeeder::class);
    }

    /** Store API'nin döndürdüğü biçimde örnek ürün. */
    protected function wooProduct(int $id, string $name, string $cat, bool $stock = true): array
    {
        return [
            'id' => $id, 'name' => $name, 'slug' => "urun-$id", 'permalink' => "https://store.test/urun/urun-$id/",
            'short_description' => '<p>Kısa &amp; öz</p>', 'is_in_stock' => $stock,
            'prices' => ['price' => '19900', 'currency_code' => 'TRY'],
            'images' => [['src' => "https://store.test/img/$id.jpg"]],
            'categories' => [['id' => 1, 'name' => ucfirst($cat), 'slug' => $cat]],
        ];
    }

    public function test_pages_render_in_both_languages(): void
    {
        foreach (['/', '/urunler', '/urunler/sabunlar', '/markamiz', '/nereden-alinir', '/dunyada-harems', '/bayilik', '/distributorluk', '/iletisim',
            '/en', '/en/products', '/en/our-brand', '/en/where-to-buy', '/en/harems-worldwide', '/en/dealership', '/en/distributorship', '/en/contact'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/')->assertSee('Sultanların güzelliğini, Torosların doğallığı ile keşfedin.');
        $this->get('/urunler/yok-boyle')->assertNotFound();
        $this->get('/sitemap.xml')->assertOk()->assertSee('/en/distributorship');
    }

    public function test_store_sync_imports_products_without_prices_and_keeps_panel_choices(): void
    {
        Http::fake(['store.test/*' => Http::sequence()
            ->push([$this->wooProduct(11, 'Nar Sabunu', 'sabun'), $this->wooProduct(12, 'C Vitamini Serumu', 'serum', false)], 200, ['X-WP-TotalPages' => '1'])
            ->push([$this->wooProduct(11, 'Nar Sabunu 100 g', 'sabun')], 200, ['X-WP-TotalPages' => '1'])]);

        $this->artisan('store:sync')->assertSuccessful();
        $this->assertSame(2, Product::count());
        $p = Product::where('woo_id', 11)->first();
        $this->assertSame('Nar Sabunu', $p->name['tr']);
        $this->assertSame('Kısa & öz', $p->short_description['tr']);
        $this->assertStringNotContainsString('19900', json_encode($p->getAttributes()));

        // Panel seçimi ve çeviri ikinci eşitlemede korunur; mağazadan kalkan ürün silinir.
        $p->update(['is_featured' => true, 'name' => ['tr' => 'Nar Sabunu', 'en' => 'Pomegranate Soap']]);
        $this->artisan('store:sync')->assertSuccessful();
        $p->refresh();
        $this->assertTrue($p->is_featured);
        $this->assertSame('Nar Sabunu 100 g', $p->name['tr']);
        $this->assertSame('Pomegranate Soap', $p->name['en']);
        $this->assertSame(1, Product::count());

        // Koleksiyon sayfası mağaza kategorisine göre süzer, Satın al bağlantısı mağazaya gider.
        $this->get('/urunler/sabunlar')->assertSee('Nar Sabunu 100 g')->assertSee('https://store.test/urun/urun-11/?utm_source', false);
        $this->get('/urunler/cilt-bakim')->assertDontSee('Nar Sabunu');
        $this->get('/en/products')->assertSee('Pomegranate Soap');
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
        $this->from('/bayilik')->post('/bayilik', [
            'company' => 'Şifa Eczanesi', 'tax_office' => 'Muratpaşa', 'tax_no' => '1234567890', 'name' => 'Ali Veli',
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
