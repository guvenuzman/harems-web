@extends('layouts.site', ['title' => $current ? $current->t('name') : __('Ürünler'), 'description' => $current?->t('summary') ?: __('Harem\'s Ottoman ürünleri: sabunlar, cilt bakımı, saç bakımı, güneş koruyucular ve bakım yağları.')])

@section('hero')
@include('partials.page-head', ['eyebrow' => __('Koleksiyonlar'), 'heading' => $current ? $current->t('name') : __('Ürünlerimiz'), 'intro' => $current?->t('summary') ?: __('Tüm ürünlerimiz online mağazamızda. Satın al düğmesi sizi ürünün mağaza sayfasına götürür.'), 'crumbs' => $current ? [__('Ürünler') => lroute('products')] : []])
@endsection

@section('content')
<section class="sec products-sec">
  <div class="wrap">
    @if ($collections->count())
    <nav class="filters" aria-label="{{ __('Koleksiyonlar') }}">
      <a href="{{ lroute('products') }}" @unless ($current) aria-current="page" @endunless>{{ __('Tümü') }}</a>
      @foreach ($collections as $c)<a href="{{ lroute('products', $c->slug) }}" @if ($current?->is($c)) aria-current="page" @endif>{{ $c->t('name') }}</a>@endforeach
    </nav>
    @endif
    @if ($products->count())
      <div class="grid products">@foreach ($products as $p) @include('sections.product-card') @endforeach</div>
      @if ($products->hasPages())
      <nav class="pager" aria-label="{{ __('Sayfalar') }}">
        @foreach ($products->getUrlRange(1, $products->lastPage()) as $n => $u)
          @if ($n === $products->currentPage())<span aria-current="page">{{ $n }}</span>@else<a href="{{ $u }}">{{ $n }}</a>@endif
        @endforeach
      </nav>
      @endif
    @else
      <div class="empty-state">
        <p class="lead">{{ __('Bu koleksiyondaki ürünleri online mağazamızda görebilirsiniz.') }}</p>
      </div>
    @endif
    <p class="center store-cta"><a class="btn btn-gold" href="{{ config('site.store_url') }}" target="_blank" rel="noopener">{{ __(':store\'a git', ['store' => parse_url(config('site.store_url'), PHP_URL_HOST)]) }} ↗</a></p>
  </div>
</section>
@endsection
