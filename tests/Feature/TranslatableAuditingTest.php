<?php

namespace NasrinrezaeiDev\LaravelMultilingualAuditTrail\Tests\Feature;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use NasrinrezaeiDev\LaravelMultilingualAuditTrail\AuditContext;
use NasrinrezaeiDev\LaravelMultilingualAuditTrail\Models\AuditLog;
use NasrinrezaeiDev\LaravelMultilingualAuditTrail\Tests\Fixtures\FakeActor;
use NasrinrezaeiDev\LaravelMultilingualAuditTrail\Tests\Fixtures\TranslatableAuditableTeam;
use NasrinrezaeiDev\LaravelMultilingualAuditTrail\Tests\TestCase;

class TranslatableAuditingTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        app(AuditContext::class)->setActor(
            new FakeActor('usr_1', 'Jane Doe', 'jane@example.com', 'admin')
        );

        app()->setLocale('en');
    }

    protected function tearDown(): void
    {
        TranslatableAuditableTeam::query()->delete();
        DB::table('translatable_team_translations')->delete();
        AuditLog::query()->delete();

        parent::tearDown();
    }

    public function test_resolved_name_appears_in_insert_snapshot_when_translation_precedes_save(): void
    {
        // Build the team in memory, attach a translation row using a
        // pre-generated UUID, THEN persist — so the translation exists
        // before the "created" snapshot fires (DB::afterCommit, right after
        // the insert's transaction commits).
        $team = new TranslatableAuditableTeam(['tenant_id' => 'org_1']);
        $team->id = (string) Str::uuid();

        DB::table('translatable_team_translations')->insert([
            'translatable_team_id' => $team->id,
            'locale'               => 'en',
            'name'                 => 'Engineering',
        ]);

        $team->save();

        $log = AuditLog::where('target_id', $team->id)->where('event', 'insert')->first();

        $this->assertNotNull($log);
        $this->assertSame('Engineering', $log->new_values['name']);
    }

    public function test_resolved_name_respects_the_current_app_locale(): void
    {
        app()->setLocale('fa');

        $team = new TranslatableAuditableTeam(['tenant_id' => 'org_1']);
        $team->id = (string) Str::uuid();

        DB::table('translatable_team_translations')->insert([
            'translatable_team_id' => $team->id,
            'locale'               => 'fa',
            'name'                 => 'تیم مهندسی',
        ]);

        $team->save();

        $log = AuditLog::where('target_id', $team->id)->where('event', 'insert')->first();

        $this->assertNotNull($log);
        $this->assertSame('تیم مهندسی', $log->new_values['name']);
    }

    public function test_falls_back_to_null_when_no_translation_exists_for_locale(): void
    {
        $team = new TranslatableAuditableTeam(['tenant_id' => 'org_1']);
        $team->id = (string) Str::uuid();
        $team->save(); // no translation row inserted at all

        $log = AuditLog::where('target_id', $team->id)->where('event', 'insert')->first();

        $this->assertNotNull($log);
        $this->assertNull($log->new_values['name']);
    }
}
