<div class="grid tiles">
  @foreach ($storeCategories as $c)
    <a class="tile" href="{{ $c->permalink }}" target="_blank" rel="noopener">
      <span class="tile-icon">
        @if ($c->image)
          <img class="ic" src="{{ $c->image }}" alt="" width="64" height="64" loading="lazy" referrerpolicy="no-referrer">
        @else
          <img class="ic" src="{{ asset('img/medallion.svg') }}" alt="" width="40" height="40">
        @endif
      </span>
      <span class="s">{{ $c->name }}</span>
      <span>{{ $c->product_count }} {{ __('ürün') }}</span>
      <span class="sr-only">{{ __('yeni sekmede açılır') }}</span>
    </a>
  @endforeach
</div>
