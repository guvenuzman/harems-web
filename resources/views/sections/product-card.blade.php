<article class="product reveal">
  <div class="frame"><div class="ph">
    @if ($p->image)
      <img src="{{ $p->image }}" alt="{{ $p->t('name') }}" loading="lazy" width="400" height="500" referrerpolicy="no-referrer">
    @else
      <span class="ph-empty" aria-hidden="true"></span>
    @endif
  </div></div>
  @if ($p->categoryName())<p class="cat">{{ $p->categoryName() }}</p>@endif
  <h3 class="s">{{ $p->t('name') }}</h3>
  @unless ($p->in_stock)<p class="soldout">{{ __('Şu an stokta yok') }}</p>@endunless
  <a class="btn btn-gold btn-sm" href="{{ $p->buyUrl() }}" target="_blank" rel="noopener">{{ __('Satın al') }} ↗<span class="sr-only"> {{ $p->t('name') }}, {{ __('yeni sekmede açılır') }}</span></a>
</article>
