<?php

namespace NasrinrezaeiDev\LaravelMultilingualAuditTrail\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use NasrinrezaeiDev\LaravelMultilingualAuditTrail\AuditContext;
use NasrinrezaeiDev\LaravelMultilingualAuditTrail\Contracts\ActsAsAuditActor;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * Populates the AuditContext for the current request by trying each
 * configured guard in order and using the first authenticated principal that
 * implements ActsAsAuditActor.
 *
 * This makes the package work with any number of guards (admin, customer,
 * api, etc.) without hardcoding guard names — the list comes from
 * config('audit-trail.guards'). An unauthenticated request (e.g. a public
 * webhook callback) correctly leaves the actor empty while still recording
 * request metadata.
 */
class SetAuditContext
{
    public function __construct(private readonly AuditContext $context)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $this->context->setRequest($request);

        $actor = $this->resolveActor();

        if ($actor !== null) {
            $this->context->setActor($actor);
        }

        return $next($request);
    }

    private function resolveActor(): ?ActsAsAuditActor
    {
        $guards = config('audit-trail.guards', []);

        foreach ($guards as $guard) {
            try {
                $user = auth($guard)->user();
            } catch (Throwable) {
                continue;
            }

            if ($user instanceof ActsAsAuditActor) {
                return $user;
            }
        }

        return null;
    }
}
