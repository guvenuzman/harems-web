@extends('layouts.site', ['title' => __('Sayfa bulunamadı')])

@section('hero')
@include('partials.page-head', ['heading' => __('Sayfa bulunamadı'), 'intro' => __('Aradığınız sayfa taşınmış ya da kaldırılmış olabilir.')])
@endsection

@section('content')
<section class="sec"><div class="wrap actions">
  <a class="btn btn-gold" href="{{ lroute('home') }}">{{ __('Ana sayfaya dön') }}</a>
  <a class="btn btn-gold-line" href="{{ lroute('contact') }}">{{ __('İletişim') }}</a>
</div></section>
@endsection
