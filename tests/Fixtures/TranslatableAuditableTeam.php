<?php

namespace NasrinrezaeiDev\LaravelMultilingualAuditTrail\Tests\Fixtures;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use NasrinrezaeiDev\LaravelMultilingualAuditTrail\Concerns\Auditable;

/**
 * Mimics a real Astrotomic-translatable + Auditable model: the audited
 * attribute ("name") lives on a separate translations table and is only
 * reachable via getTranslation(), exactly like the real-world OrgTeam model
 * this package was extracted from.
 */
class TranslatableAuditableTeam extends Model
{
    use Auditable, HasUuids;

    protected $table = 'translatable_teams';

    protected $fillable = ['tenant_id'];

    public array $translatedAttributes = ['name'];

    public function auditActions(): array
    {
        return [
            'created' => 'team.created',
            'updated' => 'team.updated',
        ];
    }

    public function auditLabel(): string
    {
        return 'Team';
    }

    public function auditableFields(): array
    {
        return [
            'name' => 'Team Name',
        ];
    }

    public function getTranslation(string $locale, bool $useFallback = true): ?object
    {
        return \Illuminate\Support\Facades\DB::table('translatable_team_translations')
            ->where('translatable_team_id', $this->id)
            ->where('locale', $locale)
            ->first();
    }
}
