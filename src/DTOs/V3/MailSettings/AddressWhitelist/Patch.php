<?php

declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\AddressWhitelist;

/**
 * Example: {"enabled":true,"list":["email1&#64;example.com","example.com"]}
 */
final class Patch extends \SDKGenerator\Runtime\DTO
{
    /**
     * Indicates if your email address whitelist is enabled.
     */
    public bool $enabled;
    /**
     * Either a single email address that you want whitelisted or a domain, for which all email addresses belonging to this domain will be whitelisted.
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
