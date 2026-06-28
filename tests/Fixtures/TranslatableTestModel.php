<?php

namespace NasrinrezaeiDev\LaravelMultilingualAuditTrail\Tests\Fixtures;

use Illuminate\Database\Eloquent\Model;

/**
 * Minimal stand-in for an Astrotomic-translatable model — implements just
 * enough of the package's surface (getTranslation, translatedAttributes)
 * for AstrotomicTranslatableResolver::supports() to detect it.
 */
class TranslatableTestModel extends Model
{
    public array $translatedAttributes = ['name'];

    protected array $fakeTranslations = [];

    public function setFakeTranslation(string $locale, string $field, ?string $value): void
    {
        $this->fakeTranslations[$locale][$field] = $value;
    }

    public function getTranslation(string $locale, bool $useFallback = true): ?object
    {
        $data = $this->fakeTranslations[$locale] ?? null;

        return $data ? (object) $data : null;
    }
}
