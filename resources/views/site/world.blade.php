@extends('layouts.site', ['title' => __('Dünyada Harems'), 'description' => __('Harem\'s ürünleri :count ülkeye ihraç ediliyor.', ['count' => $countries->count()])])

@section('hero')
@include('partials.page-head', ['eyebrow' => __('Dünyada Harems'), 'heading' => __(':count ülkede raflarda', ['count' => $countries->count()]), 'intro' => __('Avrupa\'dan Körfez\'e, Orta Asya\'dan Karayipler\'e Harem\'s ürünleri dünyanın dört bir yanında.')])
@endsection

@section('content')
<section class="sec">
  <div class="wrap">
    @include('sections.export-map')
    <ul class="country-list" style="justify-content:center;margin-top:32px;font-size:17px">@foreach ($countries as $c)<li>{{ $c->t('name') }}</li>@endforeach</ul>
  </div>
</section>
<section class="sec dark rel" style="overflow:hidden">
  <div class="pat pat-grid" aria-hidden="true"></div>
  <div class="wrap rel center">
    <h2 class="h2 s" style="margin-bottom:20px">{{ __('Ülkenizde Harem\'s yok mu?') }}</h2>
    <p class="muted" style="max-width:600px;margin:0 auto 32px">{{ __('Belgeli üretim, ihracat evrakı ve özel etiket seçenekleriyle yeni distribütörler arıyoruz.') }}</p>
    <a class="btn btn-light" href="{{ lroute('distributor') }}">{{ __('Distribütör başvurusu') }}</a>
  </div>
</section>
@endsection
