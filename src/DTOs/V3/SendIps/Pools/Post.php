<?php

declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\SendIps\Pools;

final class Post extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'name',
    ];

    protected const array VALIDATION = [
        'ips' => [
            'maxItems' => 100,
        ],
    ];

    /**
     * An array of IP addresses to assign to the IP Pool. All assignments must succeed.
     */
    public \TypedArray\StringArray $ips {
        set {
            $this->assigning('ips', $value);
            $this->ips = $value;
        }
    }
    /**
     * The name to assign to the IP Pool. An IP Pool name cannot begin with a space or period.
     */
    public string $name;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'ips' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->ips = $list : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
