<div class="grid channels">
  @foreach ($channels as $ch)
    @php($inner = $ch->logo ? '<img src="'.e(upload_url($ch->logo)).'" alt="'.e($ch->name).'" loading="lazy">' : e($ch->name))
    @if ($ch->url)
      <a class="channel" href="{{ $ch->url }}" target="_blank" rel="noopener">{!! $inner !!}<span class="sr-only"> ({{ __('yeni sekmede açılır') }})</span></a>
    @else
      <div class="channel">{!! $inner !!}</div>
    @endif
  @endforeach
</div>
