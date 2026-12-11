<?php

declare(strict_types=1);

namespace SendGridSDK\DTOs\Mc;

/**
 * in_use_resource
 *
 * A kind of resource that is using a segment, and so is blocking its deletion.
 */
final class Segments20InUseResource extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'ids',
        'type',
    ];

    /**
     * The IDs of the resources of this type using the segment.
     */
    public \TypedArray\StringArray $ids;
    /**
     * The kind of resource using the segment. New values may be added over time, so clients should tolerate an unrecognized type.
     */
    public \SendGridSDK\Enums\Segments20TypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'ids' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->ids = $list : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \SendGridSDK\Enums\Segments20TypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
