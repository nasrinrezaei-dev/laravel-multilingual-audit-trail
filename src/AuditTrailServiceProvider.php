<?php

namespace NasrinrezaeiDev\LaravelMultilingualAuditTrail;

use Illuminate\Support\ServiceProvider;
use NasrinrezaeiDev\LaravelMultilingualAuditTrail\Resolvers\TranslationResolverRegistry;

class AuditTrailServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/audit-trail.php', 'audit-trail');

        // Scoped (not singleton): see AuditContext docblock for why.
        $this->app->scoped(AuditContext::class);

        $this->app->singleton(TranslationResolverRegistry::class, function ($app) {
            $registry = new TranslationResolverRegistry();

            foreach ($app['config']['audit-trail']['translation_resolvers'] ?? [] as $resolverClass) {
                $registry->register($app->make($resolverClass));
            }

            return $registry;
        });
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/audit-trail.php' => config_path('audit-trail.php'),
            ], 'audit-trail-config');

            $this->publishes([
                __DIR__ . '/../database/migrations' => database_path('migrations'),
            ], 'audit-trail-migrations');
        }
    }
}
