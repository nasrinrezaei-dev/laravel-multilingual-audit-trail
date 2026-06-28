<?php

namespace NasrinrezaeiDev\LaravelMultilingualAuditTrail;

use Illuminate\Http\Request;
use NasrinrezaeiDev\LaravelMultilingualAuditTrail\Contracts\ActsAsAuditActor;

/**
 * Carries per-request actor and request metadata for the audit log.
 *
 * Bound as `scoped` (not `singleton`) by the service provider: a singleton
 * survives across requests under Octane and across jobs in a long-lived queue
 * worker, so audit entries could be attributed to the actor of a PREVIOUS
 * request. `scoped()` is flushed between requests/jobs and behaves
 * identically to `singleton()` under traditional PHP-FPM.
 */
class AuditContext
{
    protected ?string $actorId = null;

    protected ?string $actorLabel = null;

    protected ?string $actorContact = null;

    protected string $actorType = 'system';

    protected ?string $tenantId = null;

    protected ?string $ipAddress = null;

    protected ?string $userAgent = null;

    protected ?string $requestId = null;

    /**
     * Populate request-derived metadata (IP, user agent, request ID).
     * Call this once per request, typically from middleware.
     */
    public function setRequest(Request $request): static
    {
        $this->ipAddress = $request->ip();
        $this->userAgent = $request->userAgent();
        $this->requestId = $request->header('X-Request-ID');

        return $this;
    }

    /**
     * Populate the actor from any principal implementing ActsAsAuditActor,
     * regardless of which guard or authentication mechanism produced it.
     */
    public function setActor(ActsAsAuditActor $actor): static
    {
        $this->actorId = $actor->actorId();
        $this->actorLabel = $actor->actorLabel();
        $this->actorContact = $actor->actorContact();
        $this->actorType = $actor->actorType();

        return $this;
    }

    /**
     * Explicitly set actor fields without requiring a contract implementation
     * — useful for console commands, jobs, or system-initiated actions.
     */
    public function setActorManually(
        ?string $id,
        ?string $label = null,
        ?string $contact = null,
        string $type = 'system',
    ): static {
        $this->actorId = $id;
        $this->actorLabel = $label;
        $this->actorContact = $contact;
        $this->actorType = $type;

        return $this;
    }

    /**
     * Set the tenant/scope identifier (e.g. organization_id, team_id).
     * Optional — leave unset for single-tenant applications.
     */
    public function setTenantId(?string $tenantId): static
    {
        $this->tenantId = $tenantId;

        return $this;
    }

    public function actorId(): ?string
    {
        return $this->actorId;
    }

    public function actorLabel(): ?string
    {
        return $this->actorLabel;
    }

    public function actorContact(): ?string
    {
        return $this->actorContact;
    }

    public function actorType(): string
    {
        return $this->actorType;
    }

    public function tenantId(): ?string
    {
        return $this->tenantId;
    }

    public function ipAddress(): ?string
    {
        return $this->ipAddress;
    }

    public function userAgent(): ?string
    {
        return $this->userAgent;
    }

    public function requestId(): ?string
    {
        return $this->requestId;
    }
}
