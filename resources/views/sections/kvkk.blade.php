<p class="legal-note">{{ __('Kişisel verileriniz başvurunuzu değerlendirmek ve size dönüş yapmak için işlenir.') }}
  @if (\App\Models\Page::bySlug('kvkk'))<a href="{{ lroute('page', 'kvkk') }}">{{ __('KVKK Aydınlatma Metni') }}</a>@endif
  @if (\App\Models\Page::bySlug('cerez-politikasi'))<a href="{{ lroute('page', 'cerez-politikasi') }}">{{ __('Çerez Politikası') }}</a>@endif
</p>
<label class="check">
  <input type="checkbox" name="kvkk" value="1" required @checked(old('kvkk')) @error('kvkk') aria-invalid="true" @enderror>
  <span>{{ tsetting('forms.kvkk_text', __('Aydınlatma metnini okudum.')) }}
    @if (\App\Models\Page::bySlug('kvkk'))<a href="{{ lroute('page', 'kvkk') }}" target="_blank">{{ __('Aydınlatma metni') }}</a>@endif
    <span class="req" aria-hidden="true">*</span>
    @error('kvkk')<span class="err" style="display:block">{{ $message }}</span>@enderror
  </span>
</label>
