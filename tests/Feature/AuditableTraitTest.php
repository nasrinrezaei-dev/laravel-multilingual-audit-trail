<?php

namespace NasrinrezaeiDev\LaravelMultilingualAuditTrail\Tests\Feature;

use NasrinrezaeiDev\LaravelMultilingualAuditTrail\AuditContext;
use NasrinrezaeiDev\LaravelMultilingualAuditTrail\Models\AuditLog;
use NasrinrezaeiDev\LaravelMultilingualAuditTrail\Tests\Fixtures\FakeActor;
use NasrinrezaeiDev\LaravelMultilingualAuditTrail\Tests\Fixtures\TestTeam;
use NasrinrezaeiDev\LaravelMultilingualAuditTrail\Tests\TestCase;

class AuditableTraitTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();


        app(AuditContext::class)->setActor(
            new FakeActor('usr_1', 'Jane Doe', 'jane@example.com', 'admin')
        );
    }

    protected function tearDown(): void
    {
        TestTeam::query()->delete();
        AuditLog::query()->delete();

        parent::tearDown();
    }

    public function test_creating_a_model_writes_an_insert_audit_log(): void
    {
        $team = TestTeam::create([
            'tenant_id' => 'org_1',
            'name'      => 'Engineering',
            'is_active' => true,
        ]);

        $log = AuditLog::where('target_id', $team->id)->first();

        $this->assertNotNull($log);
        $this->assertSame('insert', $log->event);
        $this->assertSame('team.created', $log->action);
        $this->assertSame('org_1', $log->tenant_id);
        $this->assertSame('usr_1', $log->actor_id);
        $this->assertSame('Jane Doe', $log->actor_label);
        $this->assertSame('admin', $log->actor_type);
        $this->assertSame('Engineering', $log->new_values['name']);
    }

    public function test_updating_a_model_writes_an_update_audit_log_with_diff(): void
    {
        $team = TestTeam::create(['tenant_id' => 'org_1', 'name' => 'Old Name', 'is_active' => true]);

        $team->update(['name' => 'New Name']);

        $log = AuditLog::where('target_id', $team->id)->where('event', 'update')->first();

        $this->assertNotNull($log);
        $this->assertSame('team.updated', $log->action);
        $this->assertSame('Old Name', $log->old_values['name']);
        $this->assertSame('New Name', $log->new_values['name']);
        $this->assertArrayNotHasKey('is_active', $log->old_values);
    }

    public function test_updating_with_no_changes_writes_no_audit_log(): void
    {
        $team = TestTeam::create(['tenant_id' => 'org_1', 'name' => 'Same Name', 'is_active' => true]);

        $countBefore = AuditLog::count();

        $team->update(['name' => 'Same Name']);

        $this->assertSame($countBefore, AuditLog::count());
    }

    public function test_deleting_a_model_writes_a_delete_audit_log_with_label_snapshot(): void
    {
        $team = TestTeam::create(['tenant_id' => 'org_1', 'name' => 'Doomed Team', 'is_active' => true]);
        $teamId = $team->id;

        $team->delete();

        $log = AuditLog::where('target_id', $teamId)->where('event', 'delete')->first();

        $this->assertNotNull($log);
        $this->assertSame('team.deleted', $log->action);
        $this->assertSame('Team: Doomed Team', $log->target_label);
        $this->assertSame('Doomed Team', $log->old_values['name']);
    }

    public function test_with_without_auditing_suppresses_automatic_logs(): void
    {
        $countBefore = AuditLog::count();

        TestTeam::withoutAuditing(function () {
            TestTeam::create(['tenant_id' => 'org_1', 'name' => 'Silent Team', 'is_active' => true]);
        });

        $this->assertSame($countBefore, AuditLog::count());
    }

    public function test_manual_audit_log_records_a_custom_action(): void
    {
        $team = TestTeam::create(['tenant_id' => 'org_1', 'name' => 'Team A', 'is_active' => true]);

        TestTeam::auditLog(
            action: 'team.archived',
            target: $team,
            metadata: ['reason' => 'inactive for 90 days'],
        );

        $log = AuditLog::where('action', 'team.archived')->first();

        $this->assertNotNull($log);
        $this->assertSame('action', $log->event);
        $this->assertSame('inactive for 90 days', $log->metadata['reason']);
    }

    public function test_audit_logs_relation_returns_entries_for_the_model(): void
    {
        $team = TestTeam::create(['tenant_id' => 'org_1', 'name' => 'Relation Team', 'is_active' => true]);
        $team->update(['name' => 'Renamed Team']);

        $logs = $team->auditLogs()->get();

        $this->assertGreaterThanOrEqual(2, $logs->count());
    }
}
