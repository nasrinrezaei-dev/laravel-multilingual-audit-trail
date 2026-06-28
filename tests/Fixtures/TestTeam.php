<?php

namespace NasrinrezaeiDev\LaravelMultilingualAuditTrail\Tests\Fixtures;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use NasrinrezaeiDev\LaravelMultilingualAuditTrail\Concerns\Auditable;

class TestTeam extends Model
{
    use Auditable, HasUuids;

    protected $table = 'test_teams';

    protected $fillable = ['tenant_id', 'name', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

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
        return 'Team: ' . $this->name;
    }

    public function auditableFields(): array
    {
        return [
            'name'      => 'Team Name',
            'is_active' => 'Active',
        ];
    }
}
