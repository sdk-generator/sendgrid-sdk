<?php

declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Ips;

/**
 * RemoveAccountIPsRequest
 */
final class Delete extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'ips',
    ];

    protected const array VALIDATION = [
        'ips' => [
            'minItems' => 1,
            'maxItems' => 10,
        ],
    ];

    /**
     * List of specific IP addresses to remove (maximum 10 per request)
     */
    public \TypedArray\StringArray $ips {
        set {
            $this->assigning('ips', $value);
            $this->ips = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'ips' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->ips = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
