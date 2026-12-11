<label class="check">
  <input type="checkbox" name="kvkk" value="1" required @checked(old('kvkk')) @error('kvkk') aria-invalid="true" @enderror>
  <span>{{ tsetting('forms.kvkk_text', __('Kişisel verilerimin başvuruma dönüş yapılması amacıyla işlenmesine ilişkin aydınlatma metnini okudum, onaylıyorum.')) }}
    @if (\App\Models\Page::bySlug('kvkk'))<a href="{{ lroute('page', 'kvkk') }}" target="_blank">{{ __('Aydınlatma metni') }}</a>@endif
    <span class="req" aria-hidden="true">*</span>
    @error('kvkk')<span class="err" style="display:block">{{ $message }}</span>@enderror
  </span>
</label>
