@php
    $s = $submission;
    $labels = ['tax_office' => 'Vergi dairesi', 'tax_no' => 'Vergi / TC no', 'district' => 'İlçe', 'store_type' => 'Mağaza tipi', 'store_count' => 'Mağaza sayısı',
        'position' => 'Görevi', 'company_type' => 'Firma tipi', 'website' => 'Web sitesi', 'channels' => 'Satış kanalları'];
    $values = ['pharmacy' => 'Eczane', 'cosmetics_store' => 'Kozmetik mağazası', 'wholesaler' => 'Toptancı', 'pharma_warehouse' => 'Ecza deposu', 'online' => 'Online satış', 'chain' => 'Zincir mağaza',
        'distributor' => 'Distribütör', 'importer' => 'İthalatçı', 'retail_chain' => 'Perakende zinciri', 'pharmacy_chain' => 'Eczane zinciri', 'other' => 'Diğer'];
    $rows = array_filter([
        'Ad soyad' => $s->name, 'Firma' => $s->company, 'E-posta' => $s->email, 'Telefon' => $s->phone,
        'Ülke' => $s->country, 'Şehir' => $s->city,
    ]);
    foreach ((array) $s->data as $k => $v) { if (filled($v)) { $rows[$labels[$k] ?? $k] = $values[$v] ?? $v; } }
    $rows['Dil'] = strtoupper($s->locale);
@endphp
<!doctype html>
<html lang="tr"><body style="margin:0;background:#F7F1E6;font-family:Arial,Helvetica,sans-serif;color:#18210F">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr><td align="center" style="padding:24px">
<table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;background:#ffffff;border-radius:16px">
<tr><td style="padding:28px 32px 8px"><h1 style="margin:0;font-size:20px">Web sitesinden yeni başvuru</h1><p style="margin:6px 0 0;color:#5E574F;font-size:14px">{{ $s->created_at->format('d.m.Y H:i') }} · #{{ $s->id }}</p></td></tr>
<tr><td style="padding:16px 32px">
<table role="presentation" width="100%" cellpadding="8" cellspacing="0" style="font-size:14px;border-collapse:collapse">
@foreach ($rows as $k => $v)
<tr><td style="width:160px;color:#5E574F;border-bottom:1px solid #E6D9C0;vertical-align:top">{{ $k }}</td><td style="border-bottom:1px solid #E6D9C0">{{ $v }}</td></tr>
@endforeach
</table>
@if ($s->message)<p style="margin:20px 0 0;font-size:14px;line-height:22px;white-space:pre-line">{{ $s->message }}</p>@endif
</td></tr>
<tr><td style="padding:8px 32px 28px"><a href="{{ url('/admin/submissions') }}" style="display:inline-block;background:#1A1410;color:#ffffff;text-decoration:none;padding:12px 22px;border-radius:999px;font-size:14px">Panelde aç</a>
<p style="margin:14px 0 0;color:#5E574F;font-size:12px">Bu e-postayı yanıtlarsanız yanıt doğrudan başvuru sahibine gider.</p></td></tr>
</table></td></tr></table>
</body></html>
