<?php

namespace NasrinrezaeiDev\LaravelMultilingualAuditTrail\Tests\Unit;

use Illuminate\Http\Request;
use NasrinrezaeiDev\LaravelMultilingualAuditTrail\AuditContext;
use NasrinrezaeiDev\LaravelMultilingualAuditTrail\Tests\Fixtures\FakeActor;
use NasrinrezaeiDev\LaravelMultilingualAuditTrail\Tests\TestCase;

class AuditContextTest extends TestCase
{
    public function test_it_defaults_actor_type_to_system(): void
    {
        $context = new AuditContext();

        $this->assertSame('system', $context->actorType());
        $this->assertNull($context->actorId());
    }

    public function test_it_populates_actor_from_contract(): void
    {
        $context = new AuditContext();
        $actor   = new FakeActor('usr_1', 'Jane Doe', 'jane@example.com', 'admin');

        $context->setActor($actor);

        $this->assertSame('usr_1', $context->actorId());
        $this->assertSame('Jane Doe', $context->actorLabel());
        $this->assertSame('jane@example.com', $context->actorContact());
        $this->assertSame('admin', $context->actorType());
    }

    public function test_it_populates_actor_manually(): void
    {
        $context = new AuditContext();

        $context->setActorManually('sys', 'System Job', null, 'system');

        $this->assertSame('sys', $context->actorId());
        $this->assertSame('System Job', $context->actorLabel());
        $this->assertSame('system', $context->actorType());
    }

    public function test_it_captures_request_metadata(): void
    {
        $context = new AuditContext();

        $request = Request::create('/test', 'GET');
        $request->headers->set('X-Request-ID', 'req_123');

        $context->setRequest($request);

        $this->assertSame('req_123', $context->requestId());
        $this->assertNotNull($context->ipAddress());
    }

    public function test_it_sets_tenant_id(): void
    {
        $context = new AuditContext();

        $context->setTenantId('org_42');

        $this->assertSame('org_42', $context->tenantId());
    }

    public function test_tenant_id_is_nullable_by_default(): void
    {
        $context = new AuditContext();

        $this->assertNull($context->tenantId());
    }
}
