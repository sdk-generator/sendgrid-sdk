<?php

declare(strict_types=1);

namespace SendGridSDK\Responses\V3\Scopes;

final class Get extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'scopes',
    ];

    protected const array VALIDATION = [
        'scopes' => [
            'uniqueItems' => true,
        ],
    ];

    /**
     * The list of scopes for which this user has access.
     */
    public \TypedArray\StringArray $scopes {
        set {
            $this->assigning('scopes', $value);
            $this->scopes = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'scopes' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->scopes = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
