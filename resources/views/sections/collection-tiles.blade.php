<div class="grid tiles">
  @foreach ($collections as $c)
    <a class="tile" href="{{ lroute('products', $c->slug) }}" @if (isset($current) && $current?->is($c)) aria-current="page" @endif>
      <span class="tile-icon">
        @if ($c->image)
          <img class="ic" src="{{ upload_url($c->image) }}" alt="" width="64" height="64" loading="lazy">
        @else
          <img class="ic" src="{{ asset('img/medallion.svg') }}" alt="" width="40" height="40">
        @endif
      </span>
      <span class="s">{{ $c->t('name') }}</span>
      <span>{{ $c->t('summary') }}</span>
    </a>
  @endforeach
</div>
