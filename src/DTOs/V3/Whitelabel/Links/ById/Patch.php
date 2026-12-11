<?php

declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Whitelabel\Links\ById;

/**
 * Example: {"default":true}
 */
final class Patch extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'default' => [
            'jsonSchema' => '{"enum":[false,true]}',
        ],
    ];

    /**
     * Indicates if the branded link is set as the default. When setting a new default, the existing default link branding will have its default status removed automatically.
     */
    public bool $default {
        set {
            $this->assigning('default', $value);
            $this->default = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'default' => is_bool($value) ? $this->default = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
