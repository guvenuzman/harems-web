{{-- Form üst kısmı: durum mesajı ve bot tuzağı --}}
@csrf
@if (session('form_sent'))
  <div class="alert alert-ok" role="status" tabindex="-1" data-focus>{{ tsetting('forms.thanks', __('Teşekkürler, başvurunuz bize ulaştı. Ekibimiz en kısa sürede size dönecek.')) }}</div>
@elseif ($errors->any())
  <div class="alert alert-err" role="alert" tabindex="-1" data-focus>{{ __('Lütfen işaretli alanları kontrol edin.') }}</div>
@endif
<div class="hp" aria-hidden="true"><label>Website<input type="text" name="website_hp" tabindex="-1" autocomplete="off"></label></div>
