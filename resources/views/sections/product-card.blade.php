<a class="product reveal" href="{{ $p->buyUrl() }}" target="_blank" rel="noopener">
  <div class="frame"><div class="ph">
    @if ($p->image)
      <img src="{{ $p->image }}" alt="{{ $p->t('name') }}" loading="lazy" width="400" height="500" referrerpolicy="no-referrer">
    @else
      <span class="ph-empty" aria-hidden="true"></span>
    @endif
  </div></div>
  @if ($p->categoryName())<p class="cat">{{ $p->categoryName() }}</p>@endif
  <h3 class="s">{{ $p->t('name') }}</h3>
  @if ($price = $p->priceLabel())
    <p class="price">
      @if ($regular = $p->regularPriceLabel())<s>{{ $regular }}</s>@endif
      {{ $price }}
    </p>
  @endif
  @unless ($p->in_stock)<p class="soldout">{{ __('Şu an stokta yok') }}</p>@endunless
  <span class="btn btn-gold btn-sm">{{ __('Satın al') }} ↗</span>
  <span class="sr-only">{{ __('yeni sekmede açılır') }}</span>
</a>
