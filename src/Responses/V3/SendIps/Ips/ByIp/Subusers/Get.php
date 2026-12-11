<?php

declare(strict_types=1);

namespace SendGridSDK\Responses\V3\SendIps\Ips\ByIp\Subusers;

final class Get extends \SDKGenerator\Runtime\DTO
{
    public \SendGridSDK\Responses\V3\SendIps\Ips\ByIp\Subusers\Get\SubusersMetadataResponse $_metadata;
    /**
     * An array of Subuser IDs that have been assigned the specified IP address.
     */
    public \TypedArray\StringArray $result;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'result' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->result = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
