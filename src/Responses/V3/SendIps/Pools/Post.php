<?php

declare(strict_types=1);

namespace SendGridSDK\Responses\V3\SendIps\Pools;

final class Post extends \SDKGenerator\Runtime\DTO
{
    /**
     * The unique ID of the IP Pool.
     */
    public string $id;
    /**
     * An array of IP addresses assigned to the IP Pool. All assignments must succeed.
     */
    public \TypedArray\StringArray $ips;
    /**
     * The name assigned to the IP Pool.
     */
    public string $name;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'ips' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->ips = $list : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
