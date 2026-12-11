<?php

declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Batch;

/**
 * Array of IDs
 * Example: {"ids":["1234","1235"]}
 */
final class Post extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'ids',
    ];

    protected const array VALIDATION = [
        'ids' => [
            'maxItems' => 100,
        ],
    ];

    public \TypedArray\StringArray $ids {
        set {
            $this->assigning('ids', $value);
            $this->ids = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'ids' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->ids = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
