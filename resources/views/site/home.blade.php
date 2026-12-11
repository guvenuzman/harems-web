@extends('layouts.site')

@section('hero')
@include('partials.header')
<section class="hero">
  <div class="pat pat-star" aria-hidden="true"></div>
  <div class="wrap g-hero grid">
    <div>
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
<div class="gold-line"></div>
@endsection

@section('content')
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
      <h2 class="h2 s">{{ __('Öne çıkanlar') }}</h2>
      <a class="link" href="{{ config('site.store_url') }}" target="_blank" rel="noopener">{{ __(':store\'da tümünü gör', ['store' => parse_url(config('site.store_url'), PHP_URL_HOST)]) }} ↗</a>
    </div>
    <div class="grid products">
      @foreach ($featured as $p) @include('sections.product-card') @endforeach
    </div>
  </div>
</section>
@endif

<section class="sec dark rel" style="overflow:hidden">
  <div class="pat pat-grid" aria-hidden="true"></div>
  <div class="wrap grid g-story rel">
    <div class="story-img"><div class="arch"><img src="{{ asset('img/hikaye.webp') }}" alt="{{ __('Harem\'s yüz ve dekolte bakım kremleri') }}" loading="lazy" width="440" height="586"></div></div>
    <div>
      <p class="eyebrow">{{ __('Markamız') }}</p>
      <h2 class="h2 s" style="margin-bottom:24px">{{ __('Kendi tesisimizde, kendi formülümüzle') }}</h2>
      <p class="muted" style="margin:0 0 16px;max-width:520px">{{ $brandPage?->t('excerpt') ?: __('Harem\'s ürünleri, kardeş firmamız Harot Kozmetik\'in GMP belgeli tesisinde üretilir. Toros dağlarının bitkilerini hamam geleneğiyle ve bugünün cilt bakımı bilgisiyle buluşturuyoruz.') }}</p>
      <p class="s quote" style="margin-top:32px">“{{ __('Sultanların güzelliğini, Torosların doğallığı ile keşfedin.') }}”</p>
      <a class="link" style="color:var(--gold-2)" href="{{ lroute('brand') }}">{{ __('Hikayemizi okuyun') }} →</a>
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

<section class="sec bg-sand rel" style="overflow:hidden">
  <div class="pat pat-star rev" aria-hidden="true"></div>
  <div class="wrap grid g-world rel">
    <div>
      <p class="eyebrow">{{ __('Dünyada Harems') }}</p>
      <h2 class="h2 s" style="margin-bottom:20px">{{ __(':count ülkede raflarda', ['count' => $countries->count()]) }}</h2>
      <ul class="country-list">@foreach ($countries as $c)<li>{{ $c->t('name') }}</li>@endforeach</ul>
      <p style="margin:24px 0 0"><a class="link" href="{{ lroute('distributor') }}">{{ __('Ülkenizde distribütörümüz olun') }} →</a></p>
    </div>
    @include('sections.export-map')
  </div>
</section>

<section class="sec dark rel" id="bayilik" style="overflow:hidden">
  <div class="pat pat-grid" aria-hidden="true" style="opacity:.12"></div>
  <div class="wrap rel">
    <div class="head"><p class="eyebrow c">{{ __('İş ortaklığı') }}</p><h2 class="s" style="font-size:clamp(38px,5vw,56px);line-height:1.1;max-width:760px;margin:0 auto">{{ __('Harem\'s\'i kendi bölgenize taşıyın') }}</h2></div>
    @include('sections.partners')
  </div>
</section>
@endsection
