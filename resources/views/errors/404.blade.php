@extends('layouts.site', ['title' => __('Sayfa bulunamadı')])

@section('hero')
@include('partials.page-head', ['heading' => __('Sayfa bulunamadı'), 'intro' => __('Aradığınız sayfa taşınmış ya da kaldırılmış olabilir.')])
@endsection

@section('content')
<section class="sec"><div class="wrap" style="display:flex;flex-wrap:wrap;gap:14px">
  <a class="btn btn-primary" href="{{ lroute('home') }}">{{ __('Ana sayfaya dön') }}</a>
  <a class="btn btn-ghost" href="{{ lroute('contact') }}">{{ __('İletişim') }}</a>
</div></section>
@endsection
