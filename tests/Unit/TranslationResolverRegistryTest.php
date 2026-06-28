<?php

namespace NasrinrezaeiDev\LaravelMultilingualAuditTrail\Tests\Unit;

use Illuminate\Database\Eloquent\Model;
use NasrinrezaeiDev\LaravelMultilingualAuditTrail\Contracts\TranslatableFieldResolver;
use NasrinrezaeiDev\LaravelMultilingualAuditTrail\Resolvers\TranslationResolverRegistry;
use NasrinrezaeiDev\LaravelMultilingualAuditTrail\Tests\TestCase;

class TranslationResolverRegistryTest extends TestCase
{
    public function test_it_has_no_resolver_when_empty(): void
    {
        $registry = new TranslationResolverRegistry();
        $model    = new class extends Model {};

        $this->assertFalse($registry->hasResolverFor($model, 'name'));
        $this->assertNull($registry->resolve($model, 'name'));
    }

    public function test_it_dispatches_to_the_first_supporting_resolver(): void
    {
        $registry = new TranslationResolverRegistry();
        $model    = new class extends Model {};

        $nonSupporting = new class implements TranslatableFieldResolver {
            public function supports(Model $model, string $field): bool
            {
                return false;
            }

            public function resolve(Model $model, string $field, ?string $locale = null): ?string
            {
                return 'should-not-be-used';
            }
        };

        $supporting = new class implements TranslatableFieldResolver {
            public function supports(Model $model, string $field): bool
            {
                return $field === 'name';
            }

            public function resolve(Model $model, string $field, ?string $locale = null): ?string
            {
                return 'translated-value';
            }
        };

        $registry->register($nonSupporting)->register($supporting);

        $this->assertTrue($registry->hasResolverFor($model, 'name'));
        $this->assertSame('translated-value', $registry->resolve($model, 'name'));
    }

    public function test_it_returns_null_when_no_resolver_matches_the_field(): void
    {
        $registry = new TranslationResolverRegistry();
        $model    = new class extends Model {};

        $resolver = new class implements TranslatableFieldResolver {
            public function supports(Model $model, string $field): bool
            {
                return $field === 'title';
            }

            public function resolve(Model $model, string $field, ?string $locale = null): ?string
            {
                return 'irrelevant';
            }
        };

        $registry->register($resolver);

        $this->assertFalse($registry->hasResolverFor($model, 'name'));
        $this->assertNull($registry->resolve($model, 'name'));
    }
}
