<?php

declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\SendIps\Pools\ByPoolid\IpsBatchAdd;

final class Post extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'ips',
    ];

    /**
     * An array of IP addresses to assign to the specified IP Pool. All assignments must succeed.
     */
    public \TypedArray\StringArray $ips;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'ips' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->ips = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
