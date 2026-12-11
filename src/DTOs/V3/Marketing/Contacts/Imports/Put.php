<?php

declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Imports;

final class Put extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'field_mappings',
        'file_type',
    ];

    protected const array VALIDATION = [
        'field_mappings' => [
            'minItems' => 1,
            'uniqueItems' => false,
        ],
    ];

    /**
     * Import file header to reserved/custom field mapping.
     */
    public \SendGridSDK\Collections\FieldMappingsArray $field_mappings {
        set {
            $this->assigning('field_mappings', $value);
            $this->field_mappings = $value;
        }
    }
    /**
     * Upload file type.
     */
    public \SendGridSDK\Enums\FileType1Enum $file_type;
    /**
     * All contacts will be added to each of the specified lists.
     */
    public \TypedArray\StringArray $list_ids;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'file_type' => is_string($value) ? $this->file_type = \SendGridSDK\Enums\FileType1Enum::from($value) : parent::assignMember($name, $value),
            'list_ids' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->list_ids = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
