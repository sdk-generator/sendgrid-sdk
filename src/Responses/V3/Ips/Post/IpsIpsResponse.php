<?php

declare(strict_types=1);

namespace SendGridSDK\Responses\V3\Ips\Post;

final class IpsIpsResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'ip',
        'subusers',
    ];

    /**
     * IP added to account.
     */
    public string $ip;
    /**
     * Array of usernames assigned a send IP.
     */
    public \TypedArray\StringArray $subusers;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'ip' => is_string($value) ? $this->ip = $value : parent::assignMember($name, $value),
            'subusers' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->subusers = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
