<?php

namespace NasrinrezaeiDev\LaravelMultilingualAuditTrail\Tests;

use NasrinrezaeiDev\LaravelMultilingualAuditTrail\AuditTrailServiceProvider;
use Orchestra\Testbench\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function getPackageProviders($app): array
    {
        return [
            AuditTrailServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('database.default', 'testing');
        $app['config']->set('database.connections.testing', [
            'driver'   => 'sqlite',
            'database' => ':memory:',
            'prefix'   => '',
        ]);

        $app['config']->set('audit-trail.guards', ['web', 'api']);
    }

    protected function getEnvironmentSetUp($app): void
    {
        $this->defineEnvironment($app);
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
        $this->loadMigrationsFrom(__DIR__ . '/Fixtures/migrations');
        $this->artisan('migrate', ['--database' => 'testing'])->run();
    }
}
