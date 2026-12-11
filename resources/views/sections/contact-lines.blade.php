@php($phone = setting('contact.phone', '(0242) 321 48 35'))
<div class="contact-lines">
  <a href="tel:{{ preg_replace('/[^0-9+]/', '', str_starts_with($phone, '0') ? '+9'.$phone : $phone) }}">{{ $phone }}</a>
  <a href="{{ wa_link() }}" target="_blank" rel="noopener">WhatsApp +{{ preg_replace('/^(\d{2})(\d{3})(\d{3})(\d{2})(\d{2})$/', '$1 $2 $3 $4 $5', setting('contact.whatsapp', '905548829717')) }}</a>
  <a href="mailto:{{ setting('contact.email', 'info@haremskozmetik.com') }}">{{ setting('contact.email', 'info@haremskozmetik.com') }}</a>
</div>
