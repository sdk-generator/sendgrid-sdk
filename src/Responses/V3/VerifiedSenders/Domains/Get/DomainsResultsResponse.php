<?php

declare(strict_types=1);

namespace SendGridSDK\Responses\V3\VerifiedSenders\Domains\Get;

final class DomainsResultsResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'hard_failures',
        'soft_failures',
    ];

    public \TypedArray\StringArray $hard_failures;
    public \TypedArray\StringArray $soft_failures;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'hard_failures' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->hard_failures = $list : parent::assignMember($name, $value),
            'soft_failures' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->soft_failures = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
