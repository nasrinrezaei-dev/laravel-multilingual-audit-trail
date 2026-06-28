<?php

namespace NasrinrezaeiDev\LaravelMultilingualAuditTrail\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use NasrinrezaeiDev\LaravelMultilingualAuditTrail\Enums\AuditEvent;

/**
 * Append-only audit log entry — never updated or deleted after creation.
 */
class AuditLog extends Model
{
    use HasUuids;

    public const ?string UPDATED_AT = null;

    protected $table = 'audit_logs';

    protected $fillable = [
        'tenant_id',
        'actor_id',
        'actor_label',
        'actor_contact',
        'actor_type',
        'event',
        'action',
        'target_type',
        'target_id',
        'target_label',
        'old_values',
        'new_values',
        'metadata',
        'ip_address',
        'user_agent',
        'request_id',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
        'metadata'   => 'array',
        'created_at' => 'datetime',
    ];

    // ── Display helpers ───────────────────────────────────────────────────

    /** Actor label, falling back to the actor ID if no label was captured. */
    public function actorDisplayName(): string
    {
        return $this->actor_label ?? $this->actor_id ?? 'Unknown';
    }

    /** Target display label — snapshot, safe through deletes and renames. */
    public function targetLabel(): string
    {
        return $this->target_label ?? $this->target_id ?? 'Unknown';
    }

    // ── Scopes ─────────────────────────────────────────────────────────────

    public function scopeForTenant($query, string $tenantId)
    {
        return $query->where('tenant_id', $tenantId)->orderByDesc('created_at');
    }

    public function scopeForAction($query, string|\BackedEnum $action)
    {
        return $query->where('action', $action instanceof \BackedEnum ? $action->value : $action);
    }

    public function scopeForEvent($query, string|AuditEvent $event)
    {
        return $query->where('event', $event instanceof AuditEvent ? $event->value : $event);
    }

    public function scopeForActorType($query, string $actorType)
    {
        return $query->where('actor_type', $actorType);
    }

    public function scopeForTarget($query, string $targetType, string $targetId)
    {
        return $query->where('target_type', $targetType)->where('target_id', $targetId);
    }
}
