@php($legal = \App\Models\Page::where('is_active', true)->whereNotIn('slug', \App\Http\Controllers\SiteController::FIXED_PAGES)->orderBy('sort')->get())
<footer class="footer">
  <div class="wrap">
    <div class="footer-brand">
      <img class="logo-gold" src="{{ asset('img/harems-logo-gold.png') }}" alt="Harem's Ottoman" width="148" height="36">
      <p class="footer-tag">{{ __('Bitkisel özlerle doğal bakım') }}</p>
    </div>
    <div class="cols">
      <div>
        <p class="footer-address">{!! nl2br(e(setting('contact.address', "Topçular, Aspendos Blv. No:157\n07300 Muratpaşa / Antalya"))) !!}</p>
        @if ($social = array_filter((array) setting('social', [])))
        <div class="social">
          @foreach ($social as $net => $url)
            <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($net) }}">@include('partials.icon', ['name' => $net])</a>
          @endforeach
        </div>
        @endif
      </div>
      <div>
        <div class="t">{{ __('Keşfedin') }}</div>
        <ul>
          <li><a href="{{ lroute('products') }}">{{ __('Ürünler') }}</a></li>
          <li><a href="{{ lroute('brand') }}">{{ __('Markamız') }}</a></li>
          <li><a href="{{ lroute('stores') }}">{{ __('Nereden alınır') }}</a></li>
          <li><a href="{{ lroute('world') }}">{{ __('Dünyada Harems') }}</a></li>
        </ul>
      </div>
      <div>
        <div class="t">{{ __('İş ortaklığı') }}</div>
        <ul>
          <li><a href="{{ lroute('dealer') }}">{{ __('Yurt içi bayilik') }}</a></li>
          <li><a href="{{ lroute('distributor') }}">{{ __('Uluslararası distribütörlük') }}</a></li>
          <li><a href="https://harotkozmetik.com" rel="noopener">{{ __('Fason üretim: Harot Kozmetik') }}</a></li>
        </ul>
      </div>
      <div>
        <div class="t">{{ __('İletişim') }}</div>
        <ul>
          <li><a href="mailto:{{ setting('contact.email', 'info@haremskozmetik.com') }}">{{ setting('contact.email', 'info@haremskozmetik.com') }}</a></li>
          <li><a href="{{ wa_link() }}" target="_blank" rel="noopener">WhatsApp +{{ preg_replace('/^(\d{2})(\d{3})(\d{3})(\d{2})(\d{2})$/', '$1 $2 $3 $4 $5', setting('contact.whatsapp', '905548829717')) }}</a></li>
          <li><a class="footer-store" href="{{ config('site.store_url') }}" target="_blank" rel="noopener">{{ parse_url(config('site.store_url'), PHP_URL_HOST) }} ↗</a></li>
        </ul>
      </div>
    </div>
    <div class="bottom">
      <span>© {{ date('Y') }} Harem's Kozmetik</span>
      @foreach ($legal as $p)<a href="{{ lroute('page', $p->slug) }}">{{ $p->t('title') }}</a>@endforeach
    </div>
  </div>
</footer>
