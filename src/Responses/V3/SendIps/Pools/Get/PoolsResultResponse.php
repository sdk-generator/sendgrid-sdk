<?php

declare(strict_types=1);

namespace SendGridSDK\Responses\V3\SendIps\Pools\Get;

final class PoolsResultResponse extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'ips_preview' => [
            'maxItems' => 10,
        ],
    ];

    /**
     * The unique ID of the IP Pool.
     */
    public string $id;
    /**
     * A sample list of IP addresses associated with the IP Pool. The sample is limited to 10 results.
     */
    public \TypedArray\StringArray $ips_preview {
        set {
            $this->assigning('ips_preview', $value);
            $this->ips_preview = $value;
        }
    }
    /**
     * The name of the IP Pool.
     */
    public string $name;
    /**
     * An array of the unique regions of all the IP addresses returned within the IP pool.
     */
    public \SendGridSDK\Collections\AddressManagementItemsEnumArray $regions;
    /**
     * The total number of IP addresses in the IP Pool. An IP Pool can have a maximum of 100 associated IP addresses.
     */
    public int $total_ip_count;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'ips_preview' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->ips_preview = $list : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'total_ip_count' => is_int($value) ? $this->total_ip_count = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
