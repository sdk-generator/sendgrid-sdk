<?php

declare(strict_types=1);

namespace SendGridSDK\DTOs\Contactdb\RecipientResponse201;

final class ErrorsDTO extends \SDKGenerator\Runtime\DTO
{
    public \TypedArray\FloatArray $error_indices;
    public string $message;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'error_indices' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\FloatArray::class, 'float')) !== null ? $this->error_indices = $list : parent::assignMember($name, $value),
            'message' => is_string($value) ? $this->message = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
