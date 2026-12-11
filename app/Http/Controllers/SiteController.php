<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Country;
use App\Models\Faq;
use App\Models\Page;
use App\Models\Product;
use App\Models\ProductGroup;
use App\Models\SalesChannel;
use Illuminate\Http\Response;

class SiteController extends Controller
{
    /** Sabit sayfaların düzenlenebilir metinleri bu kısa adlarla Sayfalar bölümünde durur. */
    public const FIXED_PAGES = ['markamiz', 'bayilik', 'distributorluk'];

    public function home()
    {
        $featured = Product::visible()->where('is_featured', true)->limit(8)->get();
        if ($featured->isEmpty()) {
            $featured = Product::visible()->limit(8)->get();
        }

        return view('site.home', [
            'collections' => ProductGroup::visible()->get(),
            'featured' => $featured,
            'channels' => SalesChannel::visible()->get(),
            'countries' => Country::visible()->get(),
            'brandPage' => Page::bySlug('markamiz'),
        ]);
    }

    public function products(?string $collection = null)
    {
        $collections = ProductGroup::visible()->get();
        $current = $collection ? $collections->firstWhere('slug', $collection) ?? abort(404) : null;
        $query = Product::visible();
        if ($current) {
            $query->inCollection($current);
        }

        return view('site.products', [
            'collections' => $collections,
            'current' => $current,
            'products' => $query->paginate(24),
        ]);
    }

    public function brand()
    {
        return view('site.brand', [
            'page' => Page::bySlug('markamiz'),
            'certificates' => Certificate::visible()->get(),
        ]);
    }

    public function stores()
    {
        return view('site.stores', ['channels' => SalesChannel::visible()->get()]);
    }

    public function world()
    {
        return view('site.world', ['countries' => Country::visible()->get()]);
    }

    public function dealer()
    {
        return view('site.dealer', ['page' => Page::bySlug('bayilik'), 'faqs' => Faq::visible()->get()]);
    }

    public function distributor()
    {
        return view('site.distributor', ['page' => Page::bySlug('distributorluk'), 'countries' => Country::visible()->get(), 'certificates' => Certificate::visible()->get()]);
    }

    public function contact()
    {
        return view('site.contact');
    }

    public function page(string $slug)
    {
        abort_if(in_array($slug, self::FIXED_PAGES, true), 404);
        $page = Page::bySlug($slug) ?? abort(404);

        return view('site.page', ['page' => $page]);
    }

    public function sitemap(): Response
    {
        $urls = [];
        foreach (config('site.enabled_locales') as $loc) {
            foreach (['home', 'products', 'brand', 'stores', 'world', 'dealer', 'distributor', 'contact'] as $name) {
                $urls[] = route("$loc.$name");
            }
            foreach (ProductGroup::visible()->get() as $g) {
                $urls[] = route("$loc.products", $g->slug);
            }
            foreach (Page::where('is_active', true)->whereNotIn('slug', self::FIXED_PAGES)->get() as $p) {
                $urls[] = route("$loc.page", $p->slug);
            }
        }

        return response()->view('site.sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml');
    }
}
