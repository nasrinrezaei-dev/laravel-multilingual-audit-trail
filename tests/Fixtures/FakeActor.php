<?php

namespace NasrinrezaeiDev\LaravelMultilingualAuditTrail\Tests\Fixtures;

use NasrinrezaeiDev\LaravelMultilingualAuditTrail\Contracts\ActsAsAuditActor;

class FakeActor implements ActsAsAuditActor
{
    public function __construct(
        private readonly string $id,
        private readonly string $label,
        private readonly string $contact,
        private readonly string $type = 'admin',
    ) {
    }

    public function actorId(): ?string
    {
        return $this->id;
    }

    public function actorLabel(): ?string
    {
        return $this->label;
    }

    public function actorContact(): ?string
    {
        return $this->contact;
    }

    public function actorType(): string
    {
        return $this->type;
    }
}
