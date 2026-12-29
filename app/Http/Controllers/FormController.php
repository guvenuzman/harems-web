<?php

namespace App\Http\Controllers;

use App\Mail\SubmissionAutoReply;
use App\Mail\SubmissionReceived;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class FormController extends Controller
{
    public const STORE_TYPES = ['pharmacy', 'cosmetics_store', 'wholesaler', 'pharma_warehouse', 'online', 'chain', 'other'];

    public const COMPANY_TYPES = ['distributor', 'importer', 'retail_chain', 'pharmacy_chain', 'online', 'other'];

    /** Yurt içi bayilik başvurusu. */
    public function dealer(Request $request)
    {
        if (filled($request->input('website_hp'))) {
            return back()->with('form_sent', true);
        }

        $request->merge(['tax_no' => preg_replace('/\D+/', '', (string) $request->input('tax_no'))]);

        $v = $request->validate([
            'company' => ['required', 'string', 'max:160'],
            'tax_office' => ['required', 'string', 'max:80'],
            'tax_no' => ['required', 'regex:/^[0-9]{10,11}$/'],
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:40'],
            'email' => ['required', 'email', 'max:160'],
            'city' => ['required', 'string', 'max:60'],
            'district' => ['nullable', 'string', 'max:60'],
            'store_type' => ['required', 'in:'.implode(',', self::STORE_TYPES)],
            'store_count' => ['nullable', 'integer', 'min:1', 'max:10000'],
            'message' => ['nullable', 'string', 'max:3000'],
            'kvkk' => ['accepted'],
        ], [], $this->attributes());

        $this->store('dealer', $v, $request, [
            'tax_office' => $v['tax_office'], 'tax_no' => $v['tax_no'], 'district' => $v['district'] ?? null,
            'store_type' => $v['store_type'], 'store_count' => $v['store_count'] ?? null,
        ], country: 'Türkiye');

        return redirect()->to(url()->previous().'#form')->with('form_sent', true);
    }

    /** Uluslararası distribütörlük başvurusu. */
    public function distributor(Request $request)
    {
        if (filled($request->input('website_hp'))) {
            return back()->with('form_sent', true);
        }

        $v = $request->validate([
            'company' => ['required', 'string', 'max:160'],
            'name' => ['required', 'string', 'max:120'],
            'position' => ['nullable', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['required', 'string', 'max:40'],
            'country' => ['required', 'string', 'max:80'],
            'city' => ['nullable', 'string', 'max:80'],
            'company_type' => ['required', 'in:'.implode(',', self::COMPANY_TYPES)],
            'website' => ['nullable', 'string', 'max:200'],
            'channels' => ['nullable', 'string', 'max:500'],
            'message' => ['nullable', 'string', 'max:3000'],
            'kvkk' => ['accepted'],
        ], [], $this->attributes());

        $this->store('distributor', $v, $request, [
            'position' => $v['position'] ?? null, 'company_type' => $v['company_type'],
            'website' => $v['website'] ?? null, 'channels' => $v['channels'] ?? null,
        ], country: $v['country']);

        return redirect()->to(url()->previous().'#form')->with('form_sent', true);
    }

    protected function store(string $type, array $v, Request $request, array $data, ?string $country = null): void
    {
        $submission = Submission::create([
            'type' => $type,
            'name' => $v['name'],
            'company' => $v['company'] ?? null,
            'email' => $v['email'],
            'phone' => $v['phone'] ?? null,
            'country' => $country,
            'city' => $v['city'] ?? null,
            'message' => $v['message'] ?? null,
            'data' => array_filter($data, fn ($x) => filled($x)),
            'locale' => app()->getLocale(),
            'ip' => $request->ip(),
        ]);

        $to = setting('forms.recipient', config('site.form_recipient'));
        try {
            $mail = Mail::to($to);
            if ($cc = setting('forms.cc')) {
                $mail->cc($cc);
            }
            $mail->send(new SubmissionReceived($submission));
            Mail::to($submission->email)->send(new SubmissionAutoReply($submission));
        } catch (\Throwable $e) {
            Log::error('Form e-postası gönderilemedi', ['submission' => $submission->id, 'error' => $e->getMessage()]);
        }
    }

    protected function attributes(): array
    {
        return [
            'company' => __('Firma adı'), 'tax_office' => __('Vergi dairesi'), 'tax_no' => __('Vergi / TC kimlik no'),
            'name' => __('Ad soyad'), 'phone' => __('Telefon'), 'email' => __('E-posta'), 'city' => __('Şehir'),
            'store_type' => __('Mağaza tipi'), 'store_count' => __('Mağaza sayısı'), 'country' => __('Ülke'),
            'company_type' => __('Firma tipi'), 'kvkk' => __('KVKK onayı'),
        ];
    }
}
