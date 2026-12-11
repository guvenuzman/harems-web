{{-- $f alan adı, $label, $type, $req, $ac (autocomplete), $full, $hint, $attrs --}}
<label class="field @if ($full ?? false) full @endif">
  <span>{{ $label }} @if ($req ?? false)<span class="req" aria-hidden="true">*</span>@endif</span>
  @if (($type ?? 'text') === 'textarea')
    <textarea name="{{ $f }}" rows="4" maxlength="3000">{{ old($f) }}</textarea>
  @else
    <input type="{{ $type ?? 'text' }}" name="{{ $f }}" value="{{ old($f) }}" @if ($ac ?? null) autocomplete="{{ $ac }}" @endif @if ($req ?? false) required @endif {!! $attrs ?? '' !!} @error($f) aria-invalid="true" aria-describedby="e-{{ $f }}" @enderror>
  @endif
  @isset($hint)<span class="hint">{{ $hint }}</span>@endisset
  @error($f)<span class="err" id="e-{{ $f }}">{{ $message }}</span>@enderror
</label>
