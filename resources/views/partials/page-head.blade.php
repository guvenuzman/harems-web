{{-- İç sayfa başlığı: $heading, isteğe bağlı $intro, $eyebrow, $crumbs --}}
@include('partials.header')
<section class="hero page-hero">
  <div class="pat pat-star" aria-hidden="true"></div>
  <div class="wrap g-hero" style="grid-template-columns:minmax(0,1fr)">
    <div>
      <nav class="crumbs" aria-label="{{ __('Konum') }}"><a href="{{ lroute('home') }}">{{ __('Ana sayfa') }}</a>@foreach ($crumbs ?? [] as $label => $href) / <a href="{{ $href }}">{{ $label }}</a>@endforeach</nav>
      @isset($eyebrow)<p class="eyebrow"><span class="bar"></span>{{ $eyebrow }}</p>@endisset
      <h1 class="h1 s">{{ $heading }}</h1>
      @isset($intro)<p class="lead" style="max-width:620px;margin:24px 0 0">{{ $intro }}</p>@endisset
    </div>
  </div>
</section>
<div class="gold-line"></div>
