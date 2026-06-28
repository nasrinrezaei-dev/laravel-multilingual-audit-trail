# Laravel Multilingual Audit Trail

A model-agnostic audit logging package for Laravel that tracks creates, updates, deletes and custom actions — with full actor context and first-class support for translatable/multilingual fields.

Extracted from a production multi-tenant SaaS, then generalized: no hardcoded guard names, no hardcoded tenant column, no hardcoded translation library.

---

## Why this package?

Most audit-log packages either:
- assume a single auth guard, or
- assume English-only / non-translatable attributes, or
- store change diffs as raw column values (so a renamed/deleted related record becomes an unreadable ID in the log)

This package handles all three:

- **Any number of guards** — checks a configurable list and uses whichever authenticated principal implements the actor contract.
- **Translatable fields resolve to readable text** — works with `astrotomic/laravel-translatable` and `spatie/laravel-translatable` out of the box, and is extensible to any other scheme.
- **Resolvers for related records** — a changed foreign key (e.g. `manager_id`) can resolve to the manager's *name* in the diff, not just their ID, even if that manager is later soft-deleted.

---

## Installation

```bash
composer require nasrinrezaei-dev/laravel-multilingual-audit-trail
```

Publish config and migration:

```bash
php artisan vendor:publish --tag=audit-trail-config
php artisan vendor:publish --tag=audit-trail-migrations
php artisan migrate
```

Register the middleware (in `bootstrap/app.php` for Laravel 11, or `Http/Kernel.php` for Laravel 10) on whichever route groups need actor tracking:

```php
use NasrinrezaeiDev\LaravelMultilingualAuditTrail\Http\Middleware\SetAuditContext;

->withMiddleware(function (Middleware $middleware) {
    $middleware->appendToGroup('web', SetAuditContext::class);
    $middleware->appendToGroup('api', SetAuditContext::class);
})
```

Configure which guards to check, in `config/audit-trail.php`:

```php
'guards' => ['web', 'admin', 'api'],
```

---

## Usage

### 1. Make your user model an audit actor

```php
use NasrinrezaeiDev\LaravelMultilingualAuditTrail\Contracts\ActsAsAuditActor;

class User extends Authenticatable implements ActsAsAuditActor
{
    public function actorId(): ?string { return $this->id; }
    public function actorLabel(): ?string { return $this->name; }
    public function actorContact(): ?string { return $this->email; }
    public function actorType(): string { return 'customer'; }
}
```

Any guard's principal can implement this — admins, customers, API clients, whatever shape they come in.

### 2. Make a model auditable

```php
use NasrinrezaeiDev\LaravelMultilingualAuditTrail\Concerns\Auditable;

class Team extends Model
{
    use Auditable;

    public function auditActions(): array
    {
        return [
            'created' => 'team.created',
            'updated' => 'team.updated',
            'deleted' => 'team.deleted',
        ];
    }

    public function auditLabel(): string
    {
        return "Team: {$this->name}";
    }

    public function auditableFields(): array
    {
        return [
            'name'       => 'Team Name',
            'is_active'  => 'Active',
            'manager_id' => [
                'label'    => 'Manager',
                'resolver' => fn (?string $id) => $id
                    ? User::withTrashed()->find($id)?->name
                    : null,
            ],
        ];
    }
}
```

That's it — `created`, `updated` (diff-only), and `deleted` (with label snapshot) are now logged automatically.

### 3. Manual / custom actions

For actions that aren't a plain CRUD event:

```php
Team::auditLog(
    action: 'team.archived',
    target: $team,
    metadata: ['reason' => 'inactive for 90 days'],
);
```

### 4. Reading the trail

```php
$team->auditLogs()->get();

AuditLog::forTenant($organizationId)->forAction('team.created')->get();
```

### 5. Suppressing automatic logging for a block of code

Useful when a flow already writes its own semantic log entry (e.g. `user.suspended`) and you don't want a redundant generic `updated` row for the same write:

```php
User::withoutAuditing(function () {
    $user->update(['status' => 'suspended']);
});

User::auditLog(action: 'user.suspended', target: $user);
```

---

## Multilingual support

If your model uses `astrotomic/laravel-translatable` or `spatie/laravel-translatable`, translated fields listed in `auditableFields()` are automatically resolved to the current locale's text — no extra configuration needed, and the underlying package is not a hard dependency.

```php
public array $translatedAttributes = ['name', 'description']; // astrotomic

public function auditableFields(): array
{
    return [
        'name' => 'Team Name', // resolves via the registered translation resolver
    ];
}
```

### Adding your own translation scheme

Implement `TranslatableFieldResolver` and register it in `config/audit-trail.php`:

```php
use NasrinrezaeiDev\LaravelMultilingualAuditTrail\Contracts\TranslatableFieldResolver;

class MyCustomResolver implements TranslatableFieldResolver
{
    public function supports(Model $model, string $field): bool { /* ... */ }
    public function resolve(Model $model, string $field, ?string $locale = null): ?string { /* ... */ }
}
```

```php
// config/audit-trail.php
'translation_resolvers' => [
    \App\Audit\MyCustomResolver::class,
    // bundled resolvers...
],
```

---

## Multi-tenancy

The `tenant_id` column is **nullable** and free-form — set it explicitly per call, derive it automatically from a `tenant_id`/`organization_id` attribute on the audited model, or leave it `null` entirely for single-tenant applications:

```php
app(AuditContext::class)->setTenantId($organization->id);
```

---

## Architecture

src/

├── Contracts/

│   ├── ActsAsAuditActor.php          # any guard's principal can implement this

│   ├── Auditable.php                 # documents the methods a model provides

│   └── TranslatableFieldResolver.php # pluggable translation resolution

├── Resolvers/

│   ├── AstrotomicTranslatableResolver.php

│   ├── SpatieTranslatableResolver.php

│   └── TranslationResolverRegistry.php

├── Concerns/

│   └── Auditable.php                 # the trait — event binding + snapshot engine

├── Models/

│   └── AuditLog.php

├── Enums/

│   └── AuditEvent.php                # insert | update | delete | action

├── Http/Middleware/

│   └── SetAuditContext.php           # tries each configured guard in order

├── AuditContext.php                  # per-request actor + request metadata (scoped)

└── AuditTrailServiceProvider.php

**Design decisions:**

| Decision | Reasoning |
|---|---|
| `AuditContext` is `scoped`, not `singleton` | A singleton survives across requests under Octane / across jobs in a long-lived queue worker — audit entries could be attributed to the *previous* request's actor. `scoped()` is flushed correctly and behaves identically under PHP-FPM. |
| Actor identity is a contract (`ActsAsAuditActor`), not a concrete class | Different guards yield different shapes (Eloquent models, DTOs, API tokens). A shared contract avoids `instanceof` chains everywhere data flows through the system. |
| `action` and `actor_type` are free-form strings, not closed enums | The package has no opinion on your domain's vocabulary — define your own `enum AuditAction` in your app if you want one, and pass `->value` or the enum itself (both are accepted). |
| Translation resolution is a registry of pluggable resolvers | No translation library is a hard dependency; bundled resolvers cover the two most common packages, and any scheme can be added without touching this package's source. |
| `tenant_id` is nullable and freely named | Single-tenant apps simply never set it; multi-tenant apps can derive it from any column they like. |

---

## Testing

```bash
composer install
vendor/bin/phpunit
```

Covers: actor context behavior, the translation resolver registry, both bundled resolvers, and full create/update/delete/manual-log/suppression flows against real (in-memory SQLite) models — including a model whose audited field only exists on a separate translations table, mirroring real-world Astrotomic usage.

---

## Requirements

- PHP 8.2+
- Laravel 10.x or 11.x

---

## License

MIT
README_EOF