<?php

declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\ApiKeys;

/**
 * Example: {"name":"My API Key","scopes":["mail.send","alerts.create","alerts.read"]}
 */
final class Post extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'name',
    ];

    /**
     * The name you will use to describe this API Key.
     */
    public string $name;
    /**
     * The individual permissions that you are giving to this API Key.
     */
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
