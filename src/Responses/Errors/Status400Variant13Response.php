<?php

declare(strict_types=1);

namespace SendGridSDK\Responses\Errors;

/**
 * Bad Request
 */
final class Status400Variant13Response extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'errors',
    ];

    public \SendGridSDK\Collections\AccountProvisioning\Error\ResponseArray $errors;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'errors' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->errors = new \SendGridSDK\Collections\AccountProvisioning\Error\ResponseArray(\SDKGenerator\Runtime\Hydrator::models($value, \SendGridSDK\DTOs\AccountProvisioning\Error\Response::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
