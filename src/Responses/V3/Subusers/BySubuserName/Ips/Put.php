<?php

declare(strict_types=1);

namespace SendGridSDK\Responses\V3\Subusers\BySubuserName\Ips;

final class Put extends \SDKGenerator\Runtime\DTO
{
    /**
     * The IP addresses that are assigned to the subuser.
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
