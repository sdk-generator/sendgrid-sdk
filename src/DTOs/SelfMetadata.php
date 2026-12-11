<?php

declare(strict_types=1);

namespace SendGridSDK\DTOs;

/**
 * selfMetadata
 */
final class SelfMetadata extends \SDKGenerator\Runtime\DTO
{
    /**
     * A link to this object.
     */
    public string $self;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'self' => is_string($value) ? $this->self = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
