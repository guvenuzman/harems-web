<div class="grid tiles">
  @foreach ($collections as $c)
    <a class="tile" href="{{ lroute('products', $c->slug) }}" @if (isset($current) && $current?->is($c)) aria-current="page" @endif>
      @if ($c->image)<img class="ic" src="{{ upload_url($c->image) }}" alt="" style="width:64px;height:64px;object-fit:cover;border-radius:50%">@else<img class="ic" src="{{ asset('img/medallion.svg') }}" alt="">@endif
      <span class="s">{{ $c->t('name') }}</span><span>{{ $c->t('summary') }}</span>
    </a>
  @endforeach
</div>
