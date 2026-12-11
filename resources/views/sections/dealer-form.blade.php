<form class="form" id="form" method="post" action="{{ lroute('dealer.store') }}" novalidate>
  @include('sections.form-common')
  @include('sections.field', ['f' => 'company', 'label' => __('Firma adı'), 'req' => true, 'ac' => 'organization', 'full' => true])
  @include('sections.field', ['f' => 'tax_office', 'label' => __('Vergi dairesi'), 'req' => true])
  @include('sections.field', ['f' => 'tax_no', 'label' => __('Vergi / TC kimlik no'), 'req' => true, 'attrs' => 'inputmode="numeric" maxlength="11"', 'hint' => __('10 haneli vergi no ya da 11 haneli TC kimlik no')])
  @include('sections.field', ['f' => 'name', 'label' => __('Yetkili ad soyad'), 'req' => true, 'ac' => 'name'])
  @include('sections.field', ['f' => 'phone', 'label' => __('Telefon'), 'type' => 'tel', 'req' => true, 'ac' => 'tel'])
  @include('sections.field', ['f' => 'email', 'label' => __('E-posta'), 'type' => 'email', 'req' => true, 'ac' => 'email'])
  @include('sections.field', ['f' => 'city', 'label' => __('Şehir'), 'req' => true, 'ac' => 'address-level1'])
  @include('sections.field', ['f' => 'district', 'label' => __('İlçe'), 'ac' => 'address-level2'])
  <label class="field">
    <span>{{ __('Mağaza tipi') }} <span class="req" aria-hidden="true">*</span></span>
    <select name="store_type" required @error('store_type') aria-invalid="true" @enderror>
      <option value="">{{ __('Seçin') }}</option>
      @foreach (['pharmacy' => __('Eczane'), 'cosmetics_store' => __('Kozmetik mağazası'), 'wholesaler' => __('Toptancı'), 'pharma_warehouse' => __('Ecza deposu'), 'chain' => __('Zincir mağaza'), 'online' => __('Online satış'), 'other' => __('Diğer')] as $v => $l)
        <option value="{{ $v }}" @selected(old('store_type') === $v)>{{ $l }}</option>
      @endforeach
    </select>
    @error('store_type')<span class="err">{{ $message }}</span>@enderror
  </label>
  @include('sections.field', ['f' => 'store_count', 'label' => __('Mağaza sayısı'), 'type' => 'number', 'attrs' => 'min="1" max="10000" inputmode="numeric"'])
  @include('sections.field', ['f' => 'message', 'label' => __('Eklemek istedikleriniz'), 'type' => 'textarea', 'full' => true])
  @include('sections.kvkk')
  <button class="btn btn-ink full" type="submit">{{ __('Başvuruyu gönder') }}</button>
</form>
