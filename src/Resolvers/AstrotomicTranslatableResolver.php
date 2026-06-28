<?php

namespace NasrinrezaeiDev\LaravelMultilingualAuditTrail\Resolvers;

use Illuminate\Database\Eloquent\Model;
use NasrinrezaeiDev\LaravelMultilingualAuditTrail\Contracts\TranslatableFieldResolver;
use Throwable;

/**
 * Resolves translated attribute values for models using
 * astrotomic/laravel-translatable (detected via the `getTranslation` method
 * that package adds to a model, plus its public $translatedAttributes
 * property).
 *
 * This resolver is optional and only engages when the model actually has
 * the members it depends on — astrotomic/laravel-translatable is NOT a hard
 * dependency of this package.
 */
class AstrotomicTranslatableResolver implements TranslatableFieldResolver
{
    public function supports(Model $model, string $field): bool
    {
        return method_exists($model, 'getTranslation')
            && property_exists($model, 'translatedAttributes')
            && in_array($field, $model->translatedAttributes ?? [], true);
    }

    public function resolve(Model $model, string $field, ?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        try {
            $translation = $model->getTranslation($locale, false);

            return $translation?->{$field};
        } catch (Throwable) {
            return null;
        }
    }
}
