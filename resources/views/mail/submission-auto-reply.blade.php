<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ config('site.locales.'.app()->getLocale().'.dir', 'ltr') }}"><body style="margin:0;background:#F7F1E6;font-family:Arial,Helvetica,sans-serif;color:#18210F">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr><td align="center" style="padding:24px">
<table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;background:#ffffff;border-radius:16px">
<tr><td style="padding:32px">
<p style="margin:0 0 16px;font-size:16px">{{ __('Merhaba :name,', ['name' => $submission->name]) }}</p>
<p style="margin:0 0 16px;font-size:15px;line-height:24px">{{ __('Talebiniz bize ulaştı. Ekibimiz en kısa sürede sizinle iletişime geçecek.') }}</p>
<p style="margin:0 0 24px;font-size:15px;line-height:24px">{{ __('Acil durumlar için bize WhatsApp\'tan yazabilirsiniz:') }} <a href="{{ wa_link() }}" style="color:#7A5818">+{{ setting('contact.whatsapp', '905548829717') }}</a></p>
<p style="margin:0;font-size:15px">Harem's Kozmetik<br><span style="color:#5E574F;font-size:13px">{{ setting('contact.phone', '(0242) 321 48 35') }} · {{ setting('contact.email', 'info@haremskozmetik.com') }}</span></p>
</td></tr></table></td></tr></table>
</body></html>
