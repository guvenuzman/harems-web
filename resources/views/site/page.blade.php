@extends('layouts.site', ['title' => $page->t('seo_title') ?: $page->t('title'), 'description' => $page->t('seo_description') ?: $page->t('excerpt')])

@section('hero')
@include('partials.page-head', ['heading' => $page->t('title'), 'intro' => $page->t('excerpt')])
@endsection

@section('content')
<section class="sec"><div class="wrap"><div class="prose">{!! $page->t('body') !!}</div></div></section>
@endsection
