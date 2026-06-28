<?php

namespace NasrinrezaeiDev\LaravelMultilingualAuditTrail\Contracts;

/**
 * Contract for any model that wants automatic create/update/delete auditing.
 *
 * The package's Auditable trait implements the event-binding mechanics; this
 * contract documents the methods a consuming model is expected to provide so
 * the trait can call them without coupling to a concrete base class.
 */
interface Auditable
{
    /**
     * Map of lifecycle events to the action identifier that should be logged.
     * Keys: "created", "updated", "deleted". Any key may be omitted to skip
     * auditing that lifecycle event for this model.
     *
     * @return array<string, \BackedEnum|string>
     */
    public function auditActions(): array;

    /**
     * Human-readable label for this model instance, used as the audit log's
     * target_label snapshot (kept even if the record is later renamed/deleted).
     */
    public function auditLabel(): string;

    /**
     * Fields tracked for change snapshots on create/update/delete.
     *
     * Each entry may be:
     *  - a plain string label: 'is_active' => 'Active'
     *  - an array with 'label' and optional 'resolver':
     *      'manager_id' => ['label' => 'Manager', 'resolver' => fn ($id) => User::find($id)?->name]
     *
     * The resolver receives the raw attribute value and returns a
     * human-readable representation for the audit diff.
     *
     * @return array<string, string|array{label?: string, resolver?: callable}>
     */
    public function auditableFields(): array;
}
