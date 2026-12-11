<div class="faq">
  @foreach ($faqs as $i => $f)
    <details @if ($i === 0) open @endif>
      <summary>{{ $f->t('question') }}</summary>
      <div class="a">{!! $f->t('answer') !!}</div>
    </details>
  @endforeach
</div>
