@extends('layouts.site', ['title' => __('İletişim')])

@section('hero')
@include('partials.page-head', ['eyebrow' => __('İletişim'), 'heading' => __('Bize ulaşın'), 'intro' => __('Ürünler, bayilik ve distribütörlük için ekibimizle doğrudan görüşebilirsiniz.')])
@endsection

@section('content')
<section class="sec">
  <div class="wrap grid g2 contact-grid">
    <div class="contact-card">
      <p class="eyebrow"><span class="bar"></span>{{ __('İletişim') }}</p>
      <h2 class="h3 s">Harem's Kozmetik</h2>
      @include('sections.contact-lines')
      <p class="contact-address">{!! nl2br(e(setting('contact.address', "Topçular, Aspendos Blv. No:157\n07300 Muratpaşa / Antalya"))) !!}</p>
      <p class="muted">{{ tsetting('contact.hours', __('Pzt–Cuma 09:00–17:00')) }}</p>
      <p class="legal-note">{{ __('E-posta veya WhatsApp ile yazdığınızda iletinizdeki bilgiler sorunuzu yanıtlamak için işlenir.') }}
        @if (\App\Models\Page::bySlug('kvkk'))<a href="{{ lroute('page', 'kvkk') }}">{{ __('KVKK Aydınlatma Metni') }}</a>@endif
        @if (\App\Models\Page::bySlug('cerez-politikasi'))<a href="{{ lroute('page', 'cerez-politikasi') }}">{{ __('Çerez Politikası') }}</a>@endif
      </p>
      <div class="actions">
        <a class="btn btn-gold" href="{{ wa_link() }}" target="_blank" rel="noopener">{{ __('WhatsApp ile yazın') }}</a>
        <a class="btn btn-gold-line" href="{{ setting('contact.maps_url', 'https://www.google.com/maps/search/?api=1&query='.rawurlencode('Topçular, Aspendos Blv. No:157, 07300 Muratpaşa/Antalya')) }}" target="_blank" rel="noopener">{{ __('Yol tarifi al') }}</a>
      </div>
    </div>
    <div class="partner dark contact-store">
      <p class="eyebrow"><span class="bar"></span>{{ __('Online mağaza') }}</p>
      <h2 class="h3 s">{{ parse_url(config('site.store_url'), PHP_URL_HOST) }}</h2>
      <p>{{ __('Sipariş, kargo ve iade soruları için mağazamızın müşteri hizmetlerine ulaşabilirsiniz.') }}</p>
      <a class="btn btn-gold-line" href="{{ config('site.store_url') }}" target="_blank" rel="noopener">{{ parse_url(config('site.store_url'), PHP_URL_HOST) }} ↗</a>
    </div>
  </div>
</section>
@endsection
