<?php

declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Suppression\Bounces;

/**
 * Example: {"delete_all":false}
 */
final class Delete extends \SDKGenerator\Runtime\DTO
{
    /**
     * This parameter allows you to delete **every** email in your bounce list. This should not be used with the emails parameter.
     */
    public bool $delete_all;
    /**
     * Delete multiple emails from your bounce list at the same time. This should not be used with the delete_all parameter.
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
