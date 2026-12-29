@extends('layouts.site', ['title' => $page->t('seo_title') ?: $page->t('title'), 'description' => $page->t('seo_description') ?: $page->t('excerpt')])

@section('hero')
@include('partials.page-head', ['heading' => $page->t('title'), 'intro' => $page->t('excerpt')])
@endsection

@section('content')
@php
    $body = $page->t('body') ?? '';
    $address = setting('contact.address') ?: '[Şirket adresi panelden eklenecek]';
    $body = str_replace('[[CONTACT_ADDRESS]]', nl2br(e($address)), $body);
@endphp
<section class="sec"><div class="wrap"><div class="prose">{!! $body !!}</div></div></section>
@endsection
