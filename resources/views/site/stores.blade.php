@extends('layouts.site', ['title' => __('Nereden alınır'), 'description' => __('Harem\'s ürünlerini haremsstore.com, Trendyol, Hepsiburada, N11, Farmazon ve Rossmann üzerinden bulabilirsiniz.')])

@section('hero')
@include('partials.page-head', ['eyebrow' => __('Nereden alınır'), 'heading' => __('Mağazalarda ve online'), 'intro' => __('Harem\'s ürünlerini haremsstore.com, Trendyol, Hepsiburada, N11, Farmazon ve Rossmann üzerinden inceleyebilirsiniz.')])
@endsection

@section('content')
<section class="sec">
  <div class="wrap">
    @include('sections.channels')
    <div class="grid g2" style="margin-top:72px">
      <div class="partner dark"><h2 class="h3 s">{{ __('Mağazanızda satmak ister misiniz?') }}</h2><p>{{ __('Eczane, kozmetik mağazası ya da toptancıysanız bayilik başvurusu yapabilirsiniz.') }}</p><a class="btn btn-light" href="{{ lroute('dealer') }}">{{ __('Bayilik başvurusu') }}</a></div>
      <div class="partner dark"><h2 class="h3 s">{{ __('Yurt dışından mı ulaşıyorsunuz?') }}</h2><p>{{ __('Ülkenizdeki satış noktaları için bize yazın ya da distribütörümüz olun.') }}</p><a class="btn btn-gold-line" href="{{ lroute('distributor') }}">{{ __('Distribütör başvurusu') }}</a></div>
    </div>
  </div>
</section>
@endsection
