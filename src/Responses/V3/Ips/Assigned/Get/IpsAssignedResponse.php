<?php

declare(strict_types=1);

namespace SendGridSDK\Responses\V3\Ips\Assigned\Get;

final class IpsAssignedResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'ip',
        'pools',
        'start_date',
        'warmup',
    ];

    /**
     * The IP address.
     */
    public string $ip;
    /**
     * The IP pools that this IP address has been added to.
     */
    public \TypedArray\StringArray $pools;
    /**
     * The start date that this IP address was entered into warmup.
     */
    public int $start_date;
    /**
     * Indicates if this IP address is currently warming up.
     */
    public bool $warmup;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'ip' => is_string($value) ? $this->ip = $value : parent::assignMember($name, $value),
            'pools' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->pools = $list : parent::assignMember($name, $value),
            'start_date' => is_int($value) ? $this->start_date = $value : parent::assignMember($name, $value),
            'warmup' => is_bool($value) ? $this->warmup = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
