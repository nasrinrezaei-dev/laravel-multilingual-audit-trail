<?php

namespace NasrinrezaeiDev\LaravelMultilingualAuditTrail\Resolvers;

use Illuminate\Database\Eloquent\Model;
use NasrinrezaeiDev\LaravelMultilingualAuditTrail\Contracts\TranslatableFieldResolver;

/**
 * Holds a prioritized list of translation resolvers and dispatches to the
 * first one that supports a given model/field pair.
 *
 * Consumers can register additional resolvers (e.g. for a custom translation
 * scheme) via the package's config file or by calling register() directly,
 * without modifying this package's source.
 */
class TranslationResolverRegistry
{
    /** @var list<TranslatableFieldResolver> */
    protected array $resolvers = [];

    public function register(TranslatableFieldResolver $resolver): static
    {
        $this->resolvers[] = $resolver;

        return $this;
    }

    /**
     * Resolve a field's translated value using the first supporting resolver.
     * Returns null if no resolver supports the field, or if `$default` was
     * passed and no resolver matched (caller should fall back to raw value).
     */
    public function resolve(Model $model, string $field, ?string $locale = null): ?string
    {
        foreach ($this->resolvers as $resolver) {
            if ($resolver->supports($model, $field)) {
                return $resolver->resolve($model, $field, $locale);
            }
        }

        return null;
    }

    /**
     * Whether any registered resolver supports this model/field pair.
     */
    public function hasResolverFor(Model $model, string $field): bool
    {
        foreach ($this->resolvers as $resolver) {
            if ($resolver->supports($model, $field)) {
                return true;
            }
        }

        return false;
    }
}
