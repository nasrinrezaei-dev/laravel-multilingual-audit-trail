<?php

namespace NasrinrezaeiDev\LaravelMultilingualAuditTrail\Tests\Unit;

use NasrinrezaeiDev\LaravelMultilingualAuditTrail\Resolvers\AstrotomicTranslatableResolver;
use NasrinrezaeiDev\LaravelMultilingualAuditTrail\Tests\Fixtures\TranslatableTestModel;
use NasrinrezaeiDev\LaravelMultilingualAuditTrail\Tests\TestCase;

class AstrotomicTranslatableResolverTest extends TestCase
{
    public function test_it_supports_a_model_with_translated_attributes(): void
    {
        $resolver = new AstrotomicTranslatableResolver();
        $model    = new TranslatableTestModel();

        $this->assertTrue($resolver->supports($model, 'name'));
        $this->assertFalse($resolver->supports($model, 'unrelated_field'));
    }

    public function test_it_resolves_the_translated_value_for_the_given_locale(): void
    {
        $resolver = new AstrotomicTranslatableResolver();
        $model    = new TranslatableTestModel();

        $model->setFakeTranslation('en', 'name', 'Engineering Team');
        $model->setFakeTranslation('fa', 'name', 'تیم مهندسی');

        $this->assertSame('Engineering Team', $resolver->resolve($model, 'name', 'en'));
        $this->assertSame('تیم مهندسی', $resolver->resolve($model, 'name', 'fa'));
    }

    public function test_it_returns_null_when_translation_is_missing(): void
    {
        $resolver = new AstrotomicTranslatableResolver();
        $model    = new TranslatableTestModel();

        $this->assertNull($resolver->resolve($model, 'name', 'de'));
    }
}
