<?php

namespace NasrinrezaeiDev\LaravelMultilingualAuditTrail\Contracts;

/**
 * Common shape of any authenticated principal that can act as an audit actor,
 * regardless of which guard or model produced it.
 *
 * Different guards in a Laravel app often yield different shapes: an Eloquent
 * model from one guard, a plain DTO from another, an API token "user" from a
 * third. Without a shared contract, every consumer of audit data has to
 * duck-type each possible shape. Implementing this interface on any principal
 * lets the package read actor identity uniformly, no matter how it was
 * authenticated.
 */
interface ActsAsAuditActor
{
    /**
     * Unique identifier for this actor (e.g. primary key, external ID).
     */
    public function actorId(): ?string;

    /**
     * Human-readable label for this actor (e.g. full name, username).
     */
    public function actorLabel(): ?string;

    /**
     * Contact identifier for this actor (e.g. email or phone), if relevant.
     */
    public function actorContact(): ?string;

    /**
     * A short string identifying the type/source of this actor
     * (e.g. "admin", "customer", "api-client", "system").
     */
    public function actorType(): string;
}
