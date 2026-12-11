<?php

declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\AccessSettings\Whitelist;

/**
 * Example: {"ids":[1,2,3]}
 */
final class Delete extends \SDKGenerator\Runtime\DTO
{
    /**
     * An array of the IDs of the IP address that you want to remove from your allow list.
     */
    public \TypedArray\IntegerArray $ids;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'ids' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\IntegerArray::class, 'int')) !== null ? $this->ids = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
