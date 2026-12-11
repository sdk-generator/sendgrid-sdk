<?php

declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\SendIps\Ips\ByIp\SubusersBatchAdd;

final class Post extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'subusers',
    ];

    /**
     * An array of Subuser IDs to be assigned to the specified IP address. All Subuser assignments must succeed.
     */
    public \TypedArray\StringArray $subusers;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'subusers' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->subusers = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
