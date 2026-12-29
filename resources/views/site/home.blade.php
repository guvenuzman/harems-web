@extends('layouts.site')

@php
    $stats = collect(setting('stats.items', []))->filter(fn ($item) => filled($item['value'] ?? null));
    $about = tsetting('home.about') ?: ($brandPage?->t('excerpt') ?: __('Harem\'s ürünleri, kardeş firmamız Harot Kozmetik\'in GMP belgeli tesisinde üretilir. Toros dağlarının bitkilerini hamam geleneğiyle ve bugünün cilt bakımı bilgisiyle buluşturuyoruz.'));
    $heroUpload = upload_url(setting('home.hero_image'));
    $storeHome = config('site.store_url').'/';
    $slideUrl = function (?string $path): ?string {
        if (! filled($path)) {
            return null;
        }
        $path = ltrim($path, '/');

        return str_starts_with($path, 'img/') ? asset($path) : upload_url($path);
    };
    $adminSlides = collect(setting('home.hero_slides', []))->filter(fn ($slide) => filled($slide['image'] ?? null))->values();
    if ($adminSlides->isNotEmpty()) {
        $heroSlides = $adminSlides->map(function ($slide) use ($slideUrl, $storeHome) {
            $image = $slideUrl($slide['image']);

            return [
                'image' => $image,
                'image_mobile' => $slideUrl($slide['image_mobile'] ?? null) ?: $image,
                'image_wide' => $slideUrl($slide['image_wide'] ?? null),
                'url' => filled($slide['url'] ?? null) ? $slide['url'] : $storeHome,
                'alt' => filled($slide['alt'] ?? null) ? $slide['alt'] : __('Harem\'s kampanya görseli'),
            ];
        });
    } elseif ($heroUpload) {
        $heroSlides = collect([[
            'image' => $heroUpload,
            'image_mobile' => $heroUpload,
            'image_wide' => null,
            'url' => $storeHome,
            'alt' => __('Harem\'s kampanya görseli'),
        ]]);
    } else {
        $heroSlides = collect(config('site.hero_slides'))->map(fn ($slide) => [
            'image' => asset($slide['image']),
            'image_mobile' => asset($slide['image_mobile']),
            'image_wide' => filled($slide['image_wide'] ?? null) ? asset($slide['image_wide']) : null,
            'url' => $slide['url'] ?: $storeHome,
            'alt' => $slide['alt'],
        ]);
    }
@endphp

@section('hero')
@include('partials.header')
<section class="hero hero-campaign">
  <div class="hero-slider hero-campaign-slider" data-hero-slider tabindex="0" role="region" aria-roledescription="carousel" aria-label="{{ __('Hero slaytları') }}">
    <div class="hero-campaign-stage">
      <div class="hero-slides">
        @foreach ($heroSlides as $i => $slide)
          <a class="hero-slide @if ($i === 0) is-active @endif" href="{{ $slide['url'] }}" target="_blank" rel="noopener" @if ($i !== 0) tabindex="-1" aria-hidden="true" @endif>
            <img class="hero-slide-fill" src="{{ $slide['image'] }}" alt="" aria-hidden="true" @if ($i === 0) fetchpriority="high" @else loading="lazy" @endif>
            <picture>
              @if ($slide['image_mobile'] !== $slide['image'])
                <source media="(max-width: 700px)" srcset="{{ $slide['image_mobile'] }}">
              @endif
              @if (! empty($slide['image_wide']))
                <source media="(min-width: 1600px)" srcset="{{ $slide['image_wide'] }}">
              @endif
              <img class="hero-slide-art" src="{{ $slide['image'] }}" alt="{{ $slide['alt'] }}" width="1920" height="1080" @if ($i === 0) fetchpriority="high" @else loading="lazy" @endif>
            </picture>
            <span class="sr-only">{{ __('yeni sekmede açılır') }}</span>
          </a>
        @endforeach
      </div>
      @if ($heroSlides->count() > 1)
        <div class="hero-controls">
          <button class="hero-arrow hero-prev" type="button" aria-label="{{ __('Önceki slayt') }}">‹</button>
          <div class="hero-dots" role="tablist" aria-label="{{ __('Hero slaytları') }}">
            @foreach ($heroSlides as $i => $slide)
              <button class="hero-dot @if ($i === 0) is-active @endif" type="button" role="tab" aria-label="{{ __('Slayt :n', ['n' => $i + 1]) }}" aria-selected="{{ $i === 0 ? 'true' : 'false' }}"></button>
            @endforeach
          </div>
          <button class="hero-arrow hero-next" type="button" aria-label="{{ __('Sonraki slayt') }}">›</button>
        </div>
      @endif
    </div>
  </div>
  <div class="wrap hero-campaign-copy reveal">
    <p class="eyebrow"><span class="bar"></span>{{ tsetting('home.eyebrow', __('Bitkisel özlerle doğal bakım')) }}</p>
    <img class="ornament" src="{{ asset('img/ornament-divider.svg') }}" alt="" width="220" height="22">
    <h1 class="h1 s gold-shine">{{ tsetting('home.title', __('Sultanların güzelliğini, Torosların doğallığı ile keşfedin.')) }}</h1>
    <p class="lead">{{ tsetting('home.lead', __('Zeytinyağlı sabunlardan cilt serumlarına, kendi tesisimizde 1995\'ten beri ürettiğimiz bakım ürünleri.')) }}</p>
    <div class="actions">
      <a class="btn btn-gold" href="{{ lroute('products') }}">{{ tsetting('home.cta', __('Ürünleri keşfet')) }}</a>
      <a class="btn btn-gold-line" href="{{ lroute('dealer') }}">{{ __('Bayimiz olun') }}</a>
    </div>
  </div>
</section>
@endsection

@section('content')
@if ($stats->count())
<section class="trust" aria-label="{{ __('Rakamlar') }}">
  <div class="wrap trust-grid">
    @foreach ($stats as $item)
      @php($label = $item['label'][app()->getLocale()] ?? (in_array(app()->getLocale(), ['ru', 'ar'], true) ? ($item['label']['en'] ?? null) : null) ?? $item['label'][config('site.default_locale')] ?? '')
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
    <div class="head reveal"><p class="eyebrow c">{{ __('Ürün grupları') }}</p><img class="ornament" src="{{ asset('img/ornament-divider.svg') }}" alt="" width="220" height="22"><h2 class="h2 s">{{ __('Ürün Kategorilerimiz') }}</h2></div>
    @include('sections.store-categories')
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
    <div class="head reveal"><p class="eyebrow c">{{ __('Nereden alınır') }}</p><img class="ornament" src="{{ asset('img/ornament-divider.svg') }}" alt="" width="220" height="22"><h2 class="h2 s">{{ __('Mağazalarda ve online') }}</h2></div>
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
