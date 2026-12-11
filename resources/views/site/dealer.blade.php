@extends('layouts.site', ['title' => __('Yurt içi bayilik'), 'description' => __('Eczane, kozmetik mağazası ve toptancılar için Harem\'s bayilik başvuru formu.')])

@section('hero')
@include('partials.page-head', ['eyebrow' => __('İş ortaklığı'), 'heading' => $page?->t('title') ?: __('Harem\'s bayisi olun'), 'intro' => $page?->t('excerpt') ?: __('Eczane, kozmetik mağazası, ecza deposu ve toptancılar için. Formu doldurun, satış ekibimiz sizi arasın.')])
@endsection

@section('content')
<section class="sec">
  <div class="wrap grid g-form">
    <div>
      @if ($page?->t('body'))
        <div class="prose">{!! $page->t('body') !!}</div>
      @else
        <h2 class="h3 s">{{ __('Neden Harem\'s?') }}</h2>
        <ul class="benefits">
          <li>{{ __('Kendi GMP belgeli tesisimizde üretim, düzenli stok') }}</li>
          <li>{{ __('Sabundan cilt serumuna geniş ürün yelpazesi') }}</li>
          <li>{{ __('Eczane ve kozmetik raflarına uygun ambalaj') }}</li>
          <li>{{ __('Online mağazalarda bilinen marka') }}</li>
        </ul>
      @endif
      @include('sections.contact-lines')
      <p class="muted" style="margin-top:28px;font-size:14px">{{ __('Yurt dışından mı başvuruyorsunuz?') }} <a href="{{ lroute('distributor') }}">{{ __('Distribütör başvurusu') }}</a></p>
    </div>
    @include('sections.dealer-form')
  </div>
</section>
@if ($faqs->count())
<section class="sec bg-cream">
  <div class="wrap grid g-form">
    <h2 class="h2 s">{{ __('Sık sorulan sorular') }}</h2>
    @include('sections.faq')
  </div>
</section>
@endif
@endsection
