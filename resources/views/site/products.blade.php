@extends('layouts.site', ['title' => $current ? $current->name : __('Ürünler'), 'description' => __('Harem\'s ürünleri online mağazamızda. Kartlar sizi ilgili ürünün mağaza sayfasına götürür.')])

@section('hero')
@include('partials.page-head', ['eyebrow' => __('Ürün grupları'), 'heading' => $current ? $current->name : __('Ürünlerimiz'), 'intro' => __('Tüm ürünlerimiz online mağazamızda. Bir ürüne tıklayınca haremsstore.com üzerindeki sayfası açılır.'), 'crumbs' => $current ? [__('Ürünler') => lroute('products')] : []])
@endsection

@section('content')
<section class="sec products-sec">
  <div class="wrap">
    @if ($collections->count())
    <nav class="filters" aria-label="{{ __('Ürün grupları') }}">
      <a href="{{ lroute('products') }}" @unless ($current) aria-current="page" @endunless>{{ __('Tümü') }}</a>
      @foreach ($collections as $c)
        @php($active = $current && ($current->is($c) || (int) $current->parent_woo_id === (int) $c->woo_id))
        <a href="{{ lroute('products', $c->slug) }}" @if ($active) aria-current="page" @endif>{{ $c->name }}</a>
      @endforeach
    </nav>
    @endif

    @if ($current)
      @if ($children->count())
      <nav class="filters filters-sub" aria-label="{{ $current->name }}">
        @foreach ($children as $child)
          <a href="{{ lroute('products', $child->slug) }}" @if ($current->is($child)) aria-current="page" @endif>{{ $child->name }}</a>
        @endforeach
      </nav>
      @endif
      <p class="store-jump"><a class="link link-gold" href="{{ $current->permalink }}" target="_blank" rel="noopener">{{ __(':name kategorisini mağazada aç', ['name' => $current->name]) }} ↗<span class="sr-only"> {{ __('yeni sekmede açılır') }}</span></a></p>
    @endif

    @if ($current)
      @if ($products->count())
        <div class="grid products">@foreach ($products as $p) @include('sections.product-card') @endforeach</div>
      @else
        <div class="empty-state">
          <p class="lead">{{ __('Bu kategorideki ürünleri online mağazamızda görebilirsiniz.') }}</p>
        </div>
      @endif
    @elseif (count($groups))
      @foreach ($groups as $group)
        <section class="cat-group">
          <div class="head-row">
            <h2 class="h3 s gold-shine">{{ $group['category']?->name ?: __('Diğer ürünler') }}</h2>
            @if ($group['category'])
              <a class="link" href="{{ $group['category']->permalink }}" target="_blank" rel="noopener">{{ __('Mağazada gör') }} ↗<span class="sr-only"> {{ __('yeni sekmede açılır') }}</span></a>
            @endif
          </div>
          <div class="grid products">@foreach ($group['products'] as $p) @include('sections.product-card') @endforeach</div>
        </section>
      @endforeach
    @elseif ($products->count())
      <div class="grid products">@foreach ($products as $p) @include('sections.product-card') @endforeach</div>
    @else
      <div class="empty-state">
        <p class="lead">{{ __('Ürünler online mağazamızda listelenir.') }}</p>
      </div>
    @endif
    <p class="center store-cta"><a class="btn btn-gold" href="{{ config('site.store_url') }}" target="_blank" rel="noopener">{{ __(':store\'a git', ['store' => parse_url(config('site.store_url'), PHP_URL_HOST)]) }} ↗</a></p>
  </div>
</section>
@endsection
