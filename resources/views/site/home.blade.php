@extends('layouts.site')

@php
    $stats = collect(setting('stats.items', []))->filter(fn ($item) => filled($item['value'] ?? null));
    $about = tsetting('home.about') ?: ($brandPage?->t('excerpt') ?: __('Harem\'s ürünleri, kardeş firmamız Harot Kozmetik\'in GMP belgeli tesisinde üretilir. Toros dağlarının bitkilerini hamam geleneğiyle ve bugünün cilt bakımı bilgisiyle buluşturuyoruz.'));
    $heroUpload = upload_url(setting('home.hero_image'));
@endphp

@section('hero')
@include('partials.header')
<section class="hero hero-cinema">
  <div class="sparkles" aria-hidden="true"><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span></div>
  <div class="hero-veil" aria-hidden="true"></div>
  <div class="wrap hero-cinema-in">
    <div class="hero-copy reveal">
      <p class="eyebrow"><span class="bar"></span>{{ tsetting('home.eyebrow', __('Bitkisel özlerle doğal bakım')) }}</p>
      <img class="ornament" src="{{ asset('img/ornament-divider.svg') }}" alt="" width="220" height="22">
      <h1 class="h1 s gold-shine">{{ tsetting('home.title', __('Sultanların güzelliğini, Torosların doğallığı ile keşfedin.')) }}</h1>
      <p class="lead">{{ tsetting('home.lead', __('Zeytinyağlı sabunlardan cilt serumlarına, kendi tesisimizde 1995\'ten beri ürettiğimiz bakım ürünleri.')) }}</p>
      <div class="actions">
        <a class="btn btn-gold" href="{{ lroute('products') }}">{{ tsetting('home.cta', __('Ürünleri keşfet')) }}</a>
        <a class="btn btn-gold-line" href="{{ lroute('dealer') }}">{{ __('Bayimiz olun') }}</a>
      </div>
    </div>
    <div class="hero-stage reveal" data-parallax>
      <img class="hero-frame" src="{{ asset('img/gold-frame.svg') }}" alt="" width="520" height="640">
      <div class="hero-photo">
        @if ($heroUpload)
          <img src="{{ $heroUpload }}" alt="{{ __('Harem\'s doğal sabun koleksiyonu') }}" width="460" height="575" fetchpriority="high">
        @else
          <img src="{{ asset('img/hikaye.webp') }}" alt="{{ __('Harem\'s yüz ve dekolte bakım kremleri') }}" width="460" height="575" fetchpriority="high">
        @endif
      </div>
      <img class="medallion" src="{{ asset('img/medallion.svg') }}" alt="" width="56" height="56">
    </div>
  </div>
</section>
@endsection

@section('content')
@if ($stats->count())
<section class="trust" aria-label="{{ __('Rakamlar') }}">
  <div class="wrap trust-grid">
    @foreach ($stats as $item)
      @php($label = $item['label'][app()->getLocale()] ?? $item['label'][config('site.default_locale')] ?? '')
      <div class="trust-item reveal">
        <span class="s trust-value gold-shine">{{ $item['value'] }}</span>
        @if ($label)<span class="trust-label">{{ $label }}</span>@endif
      </div>
    @endforeach
  </div>
</section>
@else
<section class="trust" aria-label="{{ __('Marka özeti') }}">
  <div class="wrap trust-grid">
    <div class="trust-item reveal">
      <span class="s trust-value gold-shine">1995</span>
      <span class="trust-label">{{ __('1995\'ten beri üretim') }}</span>
    </div>
    <div class="trust-item reveal">
      <span class="s trust-value gold-shine">GMP</span>
      <span class="trust-label">{{ __('GMP belgeli tesis') }}</span>
    </div>
    <div class="trust-item reveal">
      <span class="s trust-value gold-shine">{{ $countries->count() }}</span>
      <span class="trust-label">{{ __('Dünyada Harems') }}</span>
    </div>
    <div class="trust-item reveal">
      <span class="s trust-value gold-shine">{{ $storeCategories->count() ?: '—' }}</span>
      <span class="trust-label">{{ __('Ürün grupları') }}</span>
    </div>
  </div>
</section>
@endif

@if ($storeCategories->count())
<section class="sec cream-sec">
  <div class="wrap">
    <div class="head reveal"><p class="eyebrow c">{{ __('Ürün grupları') }}</p><img class="ornament" src="{{ asset('img/ornament-divider.svg') }}" alt="" width="220" height="22"><h2 class="h2 s">{{ __('Mağazadaki kategoriler') }}</h2></div>
    @include('sections.store-categories')
  </div>
</section>
@endif

@if ($featured->count())
<section class="sec products-sec">
  <div class="wrap">
    <div class="head-row reveal">
      <div>
        <p class="eyebrow">{{ __('Ürünler') }}</p>
        <h2 class="h2 s gold-shine">{{ __('Öne çıkanlar') }}</h2>
      </div>
      <a class="link" href="{{ config('site.store_url') }}" target="_blank" rel="noopener">{{ __(':store\'da tümünü gör', ['store' => parse_url(config('site.store_url'), PHP_URL_HOST)]) }} ↗</a>
    </div>
    <div class="grid products">
      @foreach ($featured as $p) @include('sections.product-card') @endforeach
    </div>
  </div>
</section>
@endif

<section class="sec dark rel story-sec">
  <div class="pat pat-grid" aria-hidden="true"></div>
  <div class="wrap grid g-story rel">
    <div class="story-img reveal"><div class="arch"><img src="{{ asset('img/hikaye.webp') }}" alt="{{ __('Harem\'s yüz ve dekolte bakım kremleri') }}" loading="lazy" width="440" height="586"></div></div>
    <div class="reveal">
      <p class="eyebrow">{{ __('Markamız') }}</p>
      <h2 class="h2 s gold-shine">{{ __('Kendi tesisimizde, kendi formülümüzle') }}</h2>
      <p class="muted story-copy">{{ $about }}</p>
      <p class="s quote">“{{ __('Sultanların güzelliğini, Torosların doğallığı ile keşfedin.') }}”</p>
      <a class="link link-gold" href="{{ lroute('brand') }}">{{ __('Hikayemizi okuyun') }} →</a>
    </div>
  </div>
</section>

@if ($channels->count())
<section class="sec cream-sec">
  <div class="wrap">
    <div class="head reveal"><p class="eyebrow c">{{ __('Nereden alınır') }}</p><img class="ornament" src="{{ asset('img/ornament-divider.svg') }}" alt="" width="220" height="22"><h2 class="h2 s">{{ __('Eczanelerde, mağazalarda ve online') }}</h2></div>
    @include('sections.channels')
  </div>
</section>
@endif

<section class="sec dark rel world-sec">
  <div class="pat pat-grid" aria-hidden="true"></div>
  <div class="wrap grid g-world rel">
    <div class="reveal">
      <p class="eyebrow">{{ __('Dünyada Harems') }}</p>
      <h2 class="h2 s gold-shine">{{ __(':count ülkede raflarda', ['count' => $countries->count()]) }}</h2>
      <ul class="country-list">@foreach ($countries as $c)<li>{{ $c->t('name') }}</li>@endforeach</ul>
      <p class="world-cta"><a class="link link-gold" href="{{ lroute('distributor') }}">{{ __('Ülkenizde distribütörümüz olun') }} →</a></p>
    </div>
    <div class="reveal">@include('sections.export-map')</div>
  </div>
</section>

<section class="sec dark rel partner-sec" id="bayilik">
  <div class="pat pat-grid" aria-hidden="true"></div>
  <div class="wrap rel">
    <div class="head reveal"><p class="eyebrow c">{{ __('İş ortaklığı') }}</p><img class="ornament" src="{{ asset('img/ornament-divider.svg') }}" alt="" width="220" height="22"><h2 class="h2 s gold-shine partner-title">{{ __('Harem\'s\'i kendi bölgenize taşıyın') }}</h2></div>
    @include('sections.partners')
  </div>
</section>
@endsection
