<form class="form" id="form" method="post" action="{{ lroute('distributor.store') }}" novalidate>
  @include('sections.form-common')
  @include('sections.field', ['f' => 'company', 'label' => __('Firma adı'), 'req' => true, 'ac' => 'organization'])
  <label class="field">
    <span>{{ __('Firma tipi') }} <span class="req" aria-hidden="true">*</span></span>
    <select name="company_type" required @error('company_type') aria-invalid="true" @enderror>
      <option value="">{{ __('Seçin') }}</option>
      @foreach (['distributor' => __('Distribütör'), 'importer' => __('İthalatçı'), 'retail_chain' => __('Perakende zinciri'), 'pharmacy_chain' => __('Eczane zinciri'), 'online' => __('Online satış'), 'other' => __('Diğer')] as $v => $l)
        <option value="{{ $v }}" @selected(old('company_type') === $v)>{{ $l }}</option>
      @endforeach
    </select>
    @error('company_type')<span class="err">{{ $message }}</span>@enderror
  </label>
  @include('sections.field', ['f' => 'name', 'label' => __('Ad soyad'), 'req' => true, 'ac' => 'name'])
  @include('sections.field', ['f' => 'position', 'label' => __('Görev'), 'ac' => 'organization-title'])
  @include('sections.field', ['f' => 'email', 'label' => __('E-posta'), 'type' => 'email', 'req' => true, 'ac' => 'email'])
  @include('sections.field', ['f' => 'phone', 'label' => __('Telefon (ülke koduyla)'), 'type' => 'tel', 'req' => true, 'ac' => 'tel'])
  @include('sections.field', ['f' => 'country', 'label' => __('Ülke'), 'req' => true, 'ac' => 'country-name'])
  @include('sections.field', ['f' => 'city', 'label' => __('Şehir'), 'ac' => 'address-level2'])
  @include('sections.field', ['f' => 'website', 'label' => __('Web sitesi'), 'type' => 'url', 'ac' => 'url', 'full' => true, 'attrs' => 'placeholder="https://"'])
  @include('sections.field', ['f' => 'channels', 'label' => __('Satış kanallarınız ve bölgeniz'), 'full' => true, 'hint' => __('Örn. 120 eczane, 2 online mağaza, Körfez bölgesi')])
  @include('sections.field', ['f' => 'message', 'label' => __('Mesajınız'), 'type' => 'textarea', 'full' => true])
  @include('sections.kvkk')
  <button class="btn btn-ink full" type="submit">{{ __('Başvuruyu gönder') }}</button>
</form>
