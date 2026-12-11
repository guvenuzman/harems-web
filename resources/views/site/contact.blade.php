@extends('layouts.site', ['title' => __('İletişim')])

@section('hero')
@include('partials.page-head', ['eyebrow' => __('İletişim'), 'heading' => __('Bize ulaşın'), 'intro' => __('Ürünler, bayilik ve distribütörlük için ekibimizle doğrudan görüşebilirsiniz.')])
@endsection

@section('content')
<section class="sec">
  <div class="wrap grid g2">
    <div class="form" style="display:block">
      <h2 class="h3 s" style="margin-bottom:20px">Harem's Kozmetik</h2>
      @include('sections.contact-lines')
      <p style="margin:24px 0 0">{!! nl2br(e(setting('contact.address', "Topçular, Aspendos Blv. No:157\n07300 Muratpaşa / Antalya"))) !!}</p>
      <p class="muted" style="margin:8px 0 0">{{ tsetting('contact.hours', __('Pzt–Cuma 09:00–17:00')) }}</p>
      <div class="actions" style="margin-top:28px">
        <a class="btn btn-ink" href="{{ wa_link() }}" target="_blank" rel="noopener">{{ __('WhatsApp ile yazın') }}</a>
        <a class="btn btn-line" href="{{ setting('contact.maps_url', 'https://www.google.com/maps/search/?api=1&query='.rawurlencode('Topçular, Aspendos Blv. No:157, 07300 Muratpaşa/Antalya')) }}" target="_blank" rel="noopener">{{ __('Yol tarifi al') }}</a>
      </div>
    </div>
    <div class="partner dark" style="display:flex;flex-direction:column;justify-content:center">
      <h2 class="h3 s">{{ __('Online mağaza') }}</h2>
      <p>{{ __('Sipariş, kargo ve iade soruları için mağazamızın müşteri hizmetlerine ulaşabilirsiniz.') }}</p>
      <a class="btn btn-gold-line" href="{{ config('site.store_url') }}" target="_blank" rel="noopener">{{ parse_url(config('site.store_url'), PHP_URL_HOST) }} ↗</a>
    </div>
  </div>
</section>
@endsection
