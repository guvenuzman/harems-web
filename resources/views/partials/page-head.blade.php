{{-- İç sayfa başlığı: $heading, isteğe bağlı $intro, $eyebrow, $crumbs --}}
@include('partials.header')
<section class="hero page-hero">
  <div class="pat pat-star" aria-hidden="true"></div>
  <div class="wrap page-hero-in">
    <nav class="crumbs" aria-label="{{ __('Konum') }}"><a href="{{ lroute('home') }}">{{ __('Ana sayfa') }}</a>@foreach ($crumbs ?? [] as $label => $href)<span aria-hidden="true">/</span><a href="{{ $href }}">{{ $label }}</a>@endforeach @isset($heading)<span aria-hidden="true">/</span><span>{{ $heading }}</span>@endisset</nav>
    @isset($eyebrow)<p class="eyebrow"><span class="bar"></span>{{ $eyebrow }}</p>@endisset
    <h1 class="h1 s">{{ $heading }}</h1>
    @isset($intro)<p class="lead">{{ $intro }}</p>@endisset
  </div>
</section>
