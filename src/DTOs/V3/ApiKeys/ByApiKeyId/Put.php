<?php

declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\ApiKeys\ByApiKeyId;

/**
 * Example: {"name":"Profiles key","scopes":["user.profile.read","user.profile.update"]}
 */
final class Put extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'name',
    ];

    public string $name;
    public \TypedArray\StringArray $scopes;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'scopes' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->scopes = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
