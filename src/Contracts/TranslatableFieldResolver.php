<?php

namespace NasrinrezaeiDev\LaravelMultilingualAuditTrail\Contracts;

use Illuminate\Database\Eloquent\Model;

/**
 * Resolves a human-readable, locale-aware value for a translatable attribute.
 *
 * Different translation packages store translated content differently
 * (separate translation tables, JSON columns, etc.). Implementing this
 * contract lets the Auditable trait read a translated value without coupling
 * to any specific translation library.
 */
interface TranslatableFieldResolver
{
    /**
     * Whether this resolver knows how to handle the given model and field.
     */
    public function supports(Model $model, string $field): bool;

    /**
     * Resolve the field's value in the given locale (or the app's current
     * locale, if null).
     */
    public function resolve(Model $model, string $field, ?string $locale = null): ?string;
}
