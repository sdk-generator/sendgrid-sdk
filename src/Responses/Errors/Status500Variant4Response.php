<?php

declare(strict_types=1);

namespace SendGridSDK\Responses\Errors;

final class Status500Variant4Response extends \SDKGenerator\Runtime\DTO
{
    public \SendGridSDK\Collections\InternalErrorArray $errors;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'errors' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->errors = new \SendGridSDK\Collections\InternalErrorArray(\SDKGenerator\Runtime\Hydrator::models($value, \SendGridSDK\DTOs\InternalError::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
