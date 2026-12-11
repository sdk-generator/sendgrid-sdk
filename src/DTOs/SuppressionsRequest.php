<?php

declare(strict_types=1);

namespace SendGridSDK\DTOs;

/**
 * Suppressions Request Body
 * Example: {"recipient_emails":["test1&#64;example.com","test2&#64;example.com"]}
 */
final class SuppressionsRequest extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'recipient_emails',
    ];

    /**
     * The array of email addresses to add or find.
     */
    public \TypedArray\StringArray $recipient_emails;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'recipient_emails' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->recipient_emails = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
