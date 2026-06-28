<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Guards
    |--------------------------------------------------------------------------
    |
    | The list of auth guards SetAuditContext middleware will check, in
    | order, to resolve the current actor. The first authenticated principal
    | that implements ActsAsAuditActor wins. Add every guard your app uses
    | that might produce an audit actor (admin, customer, api, etc).
    |
    */
    'guards' => [
        'web',
    ],

    /*
    |--------------------------------------------------------------------------
    | Translation Resolvers
    |--------------------------------------------------------------------------
    |
    | Resolvers used to read a human-readable value for translatable fields
    | during snapshotting. Each must implement TranslatableFieldResolver.
    | Add your own resolver here if you use a translation scheme not covered
    | by the bundled ones, or remove the bundled ones you don't need.
    |
    */
    'translation_resolvers' => [
        \NasrinrezaeiDev\LaravelMultilingualAuditTrail\Resolvers\AstrotomicTranslatableResolver::class,
        \NasrinrezaeiDev\LaravelMultilingualAuditTrail\Resolvers\SpatieTranslatableResolver::class,
    ],
];
