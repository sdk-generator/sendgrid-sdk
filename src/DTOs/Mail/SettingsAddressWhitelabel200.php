<?php

declare(strict_types=1);

namespace SendGridSDK\DTOs\Mail;

/**
 * Mail Settings: Address Whitelabel
 * Example: {"enabled":true,"list":["email1&#64;example.com","example.com"]}
 */
final class SettingsAddressWhitelabel200 extends \SDKGenerator\Runtime\DTO
{
    /**
     * Indicates if you have an email address whitelist enabled.
     */
    public bool $enabled;
    /**
     * All email addresses that are currently on the whitelist.
     */
    public \TypedArray\StringArray $list;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'enabled' => is_bool($value) ? $this->enabled = $value : parent::assignMember($name, $value),
            'list' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->list = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
