<?php

declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\ScheduledSends\ByBatchId;

/**
 * Example: {"status":"pause"}
 */
final class Patch extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'status',
    ];

    /**
     * The status you would like the scheduled send to have.
     */
    public \SendGridSDK\Enums\Status\ScheduledSendsEnum $status;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'status' => is_string($value) ? $this->status = \SendGridSDK\Enums\Status\ScheduledSendsEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
