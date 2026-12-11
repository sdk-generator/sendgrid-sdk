<?php

declare(strict_types=1);

namespace SendGridSDK\Responses\Errors;

final class Status400Variant6Response extends \SDKGenerator\Runtime\DTO
{
    public \SendGridSDK\Collections\ContactsErrorArray $errors;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'errors' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->errors = new \SendGridSDK\Collections\ContactsErrorArray(\SDKGenerator\Runtime\Hydrator::models($value, \SendGridSDK\DTOs\ContactsError::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
