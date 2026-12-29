<div class="channels">
  @foreach ($channels as $ch)
    @php
      $logo = null;
      if ($ch->logo) {
          $logo = str_starts_with($ch->logo, 'img/') ? asset($ch->logo) : upload_url($ch->logo);
      } else {
          $fallback = [
              'haremsstore.com' => 'img/channels/haremsstore.webp',
              'Trendyol' => 'img/channels/trendyol.svg',
              'Hepsiburada' => 'img/channels/hepsiburada.svg',
              'N11' => 'img/channels/n11.svg',
              'Farmazon' => 'img/channels/farmazon.svg',
              'Rossmann' => 'img/channels/rossmann.svg',
          ][$ch->name] ?? null;
          $logo = $fallback ? asset($fallback) : null;
      }
    @endphp
    @if ($ch->url)
      <a class="channel" href="{{ $ch->url }}" target="_blank" rel="noopener">
        @if ($logo)
          <img src="{{ $logo }}" alt="{{ $ch->name }}" loading="lazy" height="36">
        @else
          {{ $ch->name }}
        @endif
        <span class="sr-only"> ({{ __('yeni sekmede açılır') }})</span>
      </a>
    @else
      <div class="channel">
        @if ($logo)
          <img src="{{ $logo }}" alt="{{ $ch->name }}" loading="lazy" height="36">
        @else
          {{ $ch->name }}
        @endif
      </div>
    @endif
  @endforeach
</div>
