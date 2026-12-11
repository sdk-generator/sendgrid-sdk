<?php

declare(strict_types=1);

namespace SendGridSDK\Responses\V3\Partners\Accounts\ByAccountID\Ips;

/**
 * AddAccountIPsResponse
 */
final class Post extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'ips',
        'region',
    ];

    public \TypedArray\StringArray $ips;
    /**
     * The region where the IP addresses are located
     */
    public \SendGridSDK\Enums\AddressManagementItemsEnum $region;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'ips' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->ips = $list : parent::assignMember($name, $value),
            'region' => is_string($value) ? $this->region = \SendGridSDK\Enums\AddressManagementItemsEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
