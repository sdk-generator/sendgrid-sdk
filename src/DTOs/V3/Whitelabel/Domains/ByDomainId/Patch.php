<?php

declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Whitelabel\Domains\ByDomainId;

/**
 * Example: {"default":false,"custom_spf":true}
 */
final class Patch extends \SDKGenerator\Runtime\DTO
{
    /**
     * Indicates whether to generate a custom SPF record for manual security.
     */
    public bool $custom_spf;
    /**
     * Indicates whether this is the default authenticated domain.
     */
    public bool $default;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'custom_spf' => is_bool($value) ? $this->custom_spf = $value : parent::assignMember($name, $value),
            'default' => is_bool($value) ? $this->default = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
