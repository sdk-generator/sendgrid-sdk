<?php

declare(strict_types=1);

namespace SendGridSDK\Responses\V3\Asm\Suppressions\GlobalResource;

final class Post extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'recipient_emails',
    ];

    /**
     * The email addresses that are globally suppressed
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
