@extends('layouts.site')

@php
    $stats = collect(setting('stats.items', []))->filter(fn ($item) => filled($item['value'] ?? null));
    $about = tsetting('home.about') ?: ($brandPage?->t('excerpt') ?: __('Harem\'s ürünleri, kardeş firmamız Harot Kozmetik\'in GMP belgeli tesisinde üretilir. Toros dağlarının bitkilerini hamam geleneğiyle ve bugünün cilt bakımı bilgisiyle buluşturuyoruz.'));
@endphp

@section('hero')
@include('partials.header')
<section class="hero">
  <div class="pat pat-star" aria-hidden="true"></div>
  <div class="wrap g-hero grid">
    <div class="hero-copy">
      <p class="eyebrow"><span class="bar"></span>{{ tsetting('home.eyebrow', __('Bitkisel özlerle doğal bakım')) }}</p>
      <h1 class="h1 s">{{ tsetting('home.title', __('Sultanların güzelliğini, Torosların doğallığı ile keşfedin.')) }}</h1>
      <p class="lead">{{ tsetting('home.lead', __('Zeytinyağlı sabunlardan cilt serumlarına, kendi tesisimizde 1995\'ten beri ürettiğimiz bakım ürünleri.')) }}</p>
      <div class="actions">
        <a class="btn btn-ink" href="{{ lroute('products') }}">{{ tsetting('home.cta', __('Ürünleri keşfet')) }}</a>
        <a class="btn btn-line" href="{{ lroute('dealer') }}">{{ __('Bayimiz olun') }}</a>
      </div>
    </div>
    <div class="arch-wrap">
      <div class="arch"><img src="{{ upload_url(setting('home.hero_image')) ?? asset('img/hero-sabun.webp') }}" alt="{{ __('Harem\'s doğal sabun koleksiyonu') }}" width="460" height="575" fetchpriority="high"></div>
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
      <div class="trust-item">
        <span class="s trust-value">{{ $item['value'] }}</span>
        @if ($label)<span class="trust-label">{{ $label }}</span>@endif
      </div>
    @endforeach
  </div>
</section>
@else
<section class="trust" aria-label="{{ __('Marka özeti') }}">
  <div class="wrap trust-grid">
    <div class="trust-item">
      <span class="s trust-value">1995</span>
      <span class="trust-label">{{ __('1995\'ten beri üretim') }}</span>
    </div>
    <div class="trust-item">
      <span class="s trust-value">GMP</span>
      <span class="trust-label">{{ __('GMP belgeli tesis') }}</span>
    </div>
    <div class="trust-item">
      <span class="s trust-value">{{ $countries->count() }}</span>
      <span class="trust-label">{{ __('Dünyada Harems') }}</span>
    </div>
    <div class="trust-item">
      <span class="s trust-value">{{ $collections->count() ?: '—' }}</span>
      <span class="trust-label">{{ __('Koleksiyonlar') }}</span>
    </div>
  </div>
</section>
@endif

@if ($collections->count())
<section class="sec">
  <div class="wrap">
    <div class="head"><p class="eyebrow c">{{ __('Koleksiyonlar') }}</p><h2 class="h2 s">{{ __('Ritüelinize göre seçin') }}</h2></div>
    @include('sections.collection-tiles')
  </div>
</section>
@endif

@if ($featured->count())
<section class="sec-tight">
  <div class="wrap">
    <div class="head-row">
      <div>
        <p class="eyebrow">{{ __('Ürünler') }}</p>
        <h2 class="h2 s">{{ __('Öne çıkanlar') }}</h2>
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
    <div class="story-img"><div class="arch"><img src="{{ asset('img/hikaye.webp') }}" alt="{{ __('Harem\'s yüz ve dekolte bakım kremleri') }}" loading="lazy" width="440" height="586"></div></div>
    <div>
      <p class="eyebrow">{{ __('Markamız') }}</p>
      <h2 class="h2 s">{{ __('Kendi tesisimizde, kendi formülümüzle') }}</h2>
      <p class="muted story-copy">{{ $about }}</p>
      <p class="s quote">“{{ __('Sultanların güzelliğini, Torosların doğallığı ile keşfedin.') }}”</p>
      <a class="link link-gold" href="{{ lroute('brand') }}">{{ __('Hikayemizi okuyun') }} →</a>
    </div>
  </div>
</section>

@if ($channels->count())
<section class="sec">
  <div class="wrap">
    <div class="head"><p class="eyebrow c">{{ __('Nereden alınır') }}</p><h2 class="h2 s">{{ __('Eczanelerde, mağazalarda ve online') }}</h2></div>
    @include('sections.channels')
  </div>
</section>
@endif

<section class="sec bg-sand rel world-sec">
  <div class="pat pat-star rev" aria-hidden="true"></div>
  <div class="wrap grid g-world rel">
    <div>
      <p class="eyebrow">{{ __('Dünyada Harems') }}</p>
      <h2 class="h2 s">{{ __(':count ülkede raflarda', ['count' => $countries->count()]) }}</h2>
      <ul class="country-list">@foreach ($countries as $c)<li>{{ $c->t('name') }}</li>@endforeach</ul>
      <p class="world-cta"><a class="link" href="{{ lroute('distributor') }}">{{ __('Ülkenizde distribütörümüz olun') }} →</a></p>
    </div>
    @include('sections.export-map')
  </div>
</section>

<section class="sec dark rel partner-sec" id="bayilik">
  <div class="pat pat-grid" aria-hidden="true"></div>
  <div class="wrap rel">
    <div class="head"><p class="eyebrow c">{{ __('İş ortaklığı') }}</p><h2 class="h2 s partner-title">{{ __('Harem\'s\'i kendi bölgenize taşıyın') }}</h2></div>
    @include('sections.partners')
  </div>
</section>
@endsection
