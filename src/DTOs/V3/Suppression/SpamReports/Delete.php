<?php

declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Suppression\SpamReports;

/**
 * Example: {"delete_all":false,"emails":["example1&#64;example.com","example2&#64;example.com"]}
 */
final class Delete extends \SDKGenerator\Runtime\DTO
{
    /**
     * Indicates if you want to delete all email addresses on the spam report list.
     */
    public bool $delete_all;
    /**
     * A list of specific email addresses that you want to remove from the spam report list.
     */
    public \TypedArray\StringArray $emails;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'delete_all' => is_bool($value) ? $this->delete_all = $value : parent::assignMember($name, $value),
            'emails' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->emails = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
