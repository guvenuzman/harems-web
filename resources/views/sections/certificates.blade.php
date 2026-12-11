<div class="grid auto-170">
  @foreach ($certificates as $c)
    <a class="cert" href="{{ $c->file ? upload_url($c->file) : upload_url($c->image) }}" @unless ($c->file) data-lightbox @endunless @if ($c->file) target="_blank" rel="noopener" @endif>
      <img src="{{ upload_url($c->image) }}" alt="{{ __(':name belgesi', ['name' => $c->t('name')]) }}" loading="lazy" width="280" height="400">
      <span>{{ $c->t('name') }}</span>
      @if ($c->valid_until)<small>{{ __('Geçerlilik: :date', ['date' => $c->valid_until->format('d.m.Y')]) }}</small>@endif
    </a>
  @endforeach
</div>
