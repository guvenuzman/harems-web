@extends('layouts.site', ['title' => __('Uluslararası distribütörlük'), 'description' => __('Harem\'s Ottoman uluslararası distribütörlük başvurusu: belgeli üretim, ihracat evrakı, özel etiket.')])

@section('hero')
@include('partials.page-head', ['eyebrow' => __('İş ortaklığı'), 'heading' => $page?->t('title') ?: __('Harem\'s distribütörü olun'), 'intro' => $page?->t('excerpt') ?: __('Ürünlerimiz :count ülkede satılıyor. Bölgenizde Harem\'s\'i temsil edecek distribütör ve perakende zincirleriyle çalışmak istiyoruz.', ['count' => $countries->count()])])
@endsection

@section('content')
<section class="sec">
  <div class="wrap grid g-form">
    <div>
      @if ($page?->t('body'))
        <div class="prose">{!! $page->t('body') !!}</div>
      @else
        <h2 class="h3 s">{{ __('Size sunduklarımız') }}</h2>
        <ul class="benefits">
          <li>{{ __('ISO 22716 GMP belgeli tesiste üretim') }}</li>
          <li>{{ __('Helal kozmetik belgesi ve analiz raporları') }}</li>
          <li>{{ __('İhracat evrakı ve ürün dosyası desteği') }}</li>
          <li>{{ __('Bölgenize uygun ambalaj ve etiket dili') }}</li>
        </ul>
      @endif
      @include('sections.contact-lines')
    </div>
    @include('sections.distributor-form')
  </div>
</section>
@if ($countries->count())
<section class="sec bg-sand rel" style="overflow:hidden">
  <div class="pat pat-star rev" aria-hidden="true"></div>
  <div class="wrap grid g-world rel">
    <div>
      <p class="eyebrow">{{ __('Dünyada Harems') }}</p>
      <h2 class="h2 s" style="margin-bottom:20px">{{ __(':count ülkede raflarda', ['count' => $countries->count()]) }}</h2>
      <ul class="country-list">@foreach ($countries as $c)<li>{{ $c->t('name') }}</li>@endforeach</ul>
    </div>
    @include('sections.export-map')
  </div>
</section>
@endif
@endsection
