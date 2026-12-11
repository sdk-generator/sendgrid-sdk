<?php

declare(strict_types=1);

namespace SendGridSDK\Responses\Errors;

final class Status500Variant2Response extends \SDKGenerator\Runtime\DTO
{
    public \SendGridSDK\Collections\Seq\ErrorArray $errors;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'errors' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->errors = new \SendGridSDK\Collections\Seq\ErrorArray(\SDKGenerator\Runtime\Hydrator::models($value, \SendGridSDK\DTOs\Seq\Error::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
