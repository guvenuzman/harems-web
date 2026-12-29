<?php

namespace App\Models\Concerns;

/**
 * JSON sütunlarda {"tr": "...", "en": "..."} şeklinde çok dilli içerik.
 * $translatable dizisindeki alanlar array olarak cast edilir.
 * Okurken: $model->t('title') geçerli dili, yoksa Türkçeyi döndürür.
 */
trait HasTranslations
{
    public function initializeHasTranslations(): void
    {
        foreach ($this->translatable ?? [] as $field) {
            $this->mergeCasts([$field => 'array']);
        }
    }

    public function t(string $field, ?string $locale = null): ?string
    {
        $values = $this->getAttribute($field) ?? [];
        $locale ??= app()->getLocale();

        $value = $values[$locale] ?? null;
        if (blank($value) && in_array($locale, ['ru', 'ar'], true)) {
            $value = $values['en'] ?? null;
        }
        if (blank($value)) {
            $value = $values[config('site.default_locale')] ?? null;
        }

        return $value;
    }
}
