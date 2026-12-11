<?php

declare(strict_types=1);

namespace SendGridSDK\Responses\V3\SendIps\Ips\ByIp\SubusersBatchAdd;

final class Post extends \SDKGenerator\Runtime\DTO
{
    /**
     * The IP address the Subusers were assigned to.
     */
    public string $ip;
    /**
     * An array of Subuser IDs that were assigned to the specified IP address.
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
