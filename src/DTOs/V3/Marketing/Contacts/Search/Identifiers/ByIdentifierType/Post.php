<?php

declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Search\Identifiers\ByIdentifierType;

/**
 * Example: {"identifiers":["contact&#64;example.com"]}
 */
final class Post extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'identifiers',
    ];

    /**
     * One or more more identifier values of the given identifier type to search for in your Marketing Campaigns contacts.
     */
    public \TypedArray\StringArray $identifiers;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'identifiers' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->identifiers = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
