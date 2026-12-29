@php($social = social_links())
@if ($social)
<div class="social {{ $class ?? '' }}">
  @foreach ($social as $network => $url)
    <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ ['instagram' => 'Instagram', 'facebook' => 'Facebook', 'youtube' => 'YouTube', 'linkedin' => 'LinkedIn', 'tiktok' => 'TikTok', 'x' => 'X'][$network] ?? ucfirst($network) }}">
      @include('partials.icon', ['name' => $network])
      <span class="sr-only">{{ __('yeni sekmede açılır') }}</span>
    </a>
  @endforeach
</div>
@endif
