@php($r = request()->route()?->getName() ?? '')
@php($alts = alternate_urls())
<header class="site-header" id="site-header">
  <div class="wrap bar-in">
    <a class="logo" href="{{ lroute('home') }}"><img src="{{ asset('img/harems-logo-gold.png') }}" alt="Harem's Ottoman" width="148" height="36"><span class="sr-only">{{ __('Ana sayfa') }}</span></a>
    <button class="menu-btn" type="button" aria-expanded="false" aria-controls="main-nav" aria-label="{{ __('Menü') }}" data-menu-open="{{ __('Menü') }}" data-menu-close="{{ __('Menüyü kapat') }}">
      <span class="menu-btn-bars" aria-hidden="true"></span>
      <span class="menu-btn-label">{{ __('Menü') }}</span>
    </button>
    <nav class="nav" id="main-nav" aria-label="{{ __('Ana menü') }}">
      @foreach (['products' => __('Ürünler'), 'brand' => __('Markamız'), 'stores' => __('Nereden alınır'), 'world' => __('Dünyada Harems'), 'dealer' => __('Bayilik'), 'contact' => __('İletişim')] as $name => $label)
        <a href="{{ lroute($name) }}" @if (str_ends_with($r, '.'.$name) || ($name === 'dealer' && str_ends_with($r, '.distributor'))) aria-current="page" @endif>{{ $label }}</a>
      @endforeach
      @include('partials.social', ['class' => 'social-nav'])
    </nav>
    @include('partials.social', ['class' => 'social-header'])
    @if (count($alts) > 1)
    <nav class="langs" aria-label="{{ __('Dil seçimi') }}">
      @foreach ($alts as $code => $href)
        <a href="{{ $href }}" hreflang="{{ $code }}" lang="{{ $code }}" title="{{ config("site.locales.$code.name") }}" @if ($code === app()->getLocale()) aria-current="true" @endif>{{ config("site.locales.$code.short") }}</a>
      @endforeach
    </nav>
    @endif
  </div>
</header>
