<?php

namespace NasrinrezaeiDev\LaravelMultilingualAuditTrail\Resolvers;

use Illuminate\Database\Eloquent\Model;
use NasrinrezaeiDev\LaravelMultilingualAuditTrail\Contracts\TranslatableFieldResolver;
use Throwable;

/**
 * Resolves translated attribute values for models using
 * spatie/laravel-translatable (JSON-column based translations, detected via
 * the `getTranslatedLocales` method that package adds to a model).
 */
class SpatieTranslatableResolver implements TranslatableFieldResolver
{
    public function supports(Model $model, string $field): bool
    {
        return method_exists($model, 'getTranslatedLocales')
            && property_exists($model, 'translatable')
            && in_array($field, $model->translatable ?? [], true);
    }

    public function resolve(Model $model, string $field, ?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        try {
            return $model->getTranslation($field, $locale, false);
        } catch (Throwable) {
            return null;
        }
    }
}
