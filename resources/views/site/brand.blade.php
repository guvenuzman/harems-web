@extends('layouts.site', ['title' => __('Markamız'), 'description' => $page?->t('seo_description') ?: __('Harem\'s Ottoman: Osmanlı hamam geleneğini ve Toros bitkilerini bugünün cilt bakımıyla buluşturan kozmetik markası.')])

@section('hero')
@include('partials.page-head', ['eyebrow' => __('Markamız'), 'heading' => $page?->t('title') ?: __('Kendi tesisimizde, kendi formülümüzle'), 'intro' => $page?->t('excerpt') ?: __('Harem\'s ürünleri, kardeş firmamız Harot Kozmetik\'in GMP belgeli tesisinde üretilir.')])
@endsection

@section('content')
<section class="sec">
  <div class="wrap grid g-story">
    <div class="story-img" style="margin-top:14px"><div class="arch"><img src="{{ upload_url($page?->image) ?? asset('img/hikaye.webp') }}" alt="{{ __('Harem\'s yüz ve dekolte bakım kremleri') }}" loading="lazy" width="440" height="586"></div></div>
    <div class="prose">
      {!! $page?->t('body') ?: '<p>'.e(__('Toros dağlarının bitkilerini hamam geleneğiyle ve bugünün cilt bakımı bilgisiyle buluşturuyoruz. Ürünlerimiz 1995\'ten beri kozmetik üreten kardeş firmamız Harot Kozmetik\'in tesisinde, ISO 22716 iyi üretim uygulamalarına göre üretilir.')).'</p>' !!}
      <p class="s quote" style="color:var(--gold-text)">“{{ __('Sultanların güzelliğini, Torosların doğallığı ile keşfedin.') }}”</p>
    </div>
  </div>
</section>
@if ($mp4 = upload_url(setting('video.mp4')))
<section class="sec dark rel" style="overflow:hidden">
  <div class="pat pat-grid" aria-hidden="true"></div>
  <div class="wrap grid g-story rel">
    <div>
      <p class="eyebrow">{{ __('Üretim') }}</p>
      <h2 class="h2 s" style="margin-bottom:20px">{{ __('Her ürün kendi tesisimizden çıkar') }}</h2>
      <p class="muted" style="margin:0 0 24px">{{ __('Dolumdan paketlemeye kadar tüm aşamalar Harot Kozmetik tesisinde, kalite kontrol ekibinin gözetiminde yapılır.') }}</p>
      <a class="link" style="color:var(--gold-2)" href="https://harotkozmetik.com" rel="noopener">harotkozmetik.com →</a>
    </div>
    <div class="story-img" style="max-width:340px">
      <div class="arch" style="background:var(--ink)"><video id="brand-video" src="{{ $mp4 }}" poster="{{ upload_url(setting('video.poster')) }}" muted loop playsinline preload="none" style="width:100%;height:100%;object-fit:cover" aria-label="{{ __('Üretim tesisinden görüntüler') }}"></video></div>
      <button class="btn btn-gold-line btn-sm" type="button" style="margin:20px auto 0;display:flex" data-video-toggle="brand-video" data-play="▶ {{ __('Videoyu oynat') }}" data-pause="❚❚ {{ __('Videoyu duraklat') }}">▶ {{ __('Videoyu oynat') }}</button>
    </div>
  </div>
</section>
@endif

@if ($certificates->count())
<section class="sec bg-cream">
  <div class="wrap">
    <div class="head"><p class="eyebrow c">{{ __('Kalite') }}</p><h2 class="h2 s">{{ __('Belgeli üretim') }}</h2></div>
    @include('sections.certificates')
  </div>
</section>
@endif
@endsection
