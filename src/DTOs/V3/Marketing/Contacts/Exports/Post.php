<?php

declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Exports;

final class Post extends \SDKGenerator\Runtime\DTO
{
    /**
     * File type for export file. Choose from `json` or `csv`.
     */
    public \SendGridSDK\Enums\FileTypeEnum $file_type;
    /**
     * IDs of the contact lists you want to export.
     */
    public \TypedArray\StringArray $list_ids;
    /**
     * The maximum size of an export file in MB. Note that when this option is specified, multiple output files may be returned from the export.
     */
    public int $max_file_size;
    public \SendGridSDK\DTOs\V3\Marketing\Contacts\Exports\Post\ExportsNotificationsDTO $notifications;
    /**
     * IDs of the contact segments you want to export.
     */
    public \TypedArray\StringArray $segment_ids;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'file_type' => is_string($value) ? $this->file_type = \SendGridSDK\Enums\FileTypeEnum::from($value) : parent::assignMember($name, $value),
            'list_ids' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->list_ids = $list : parent::assignMember($name, $value),
            'max_file_size' => is_int($value) ? $this->max_file_size = $value : parent::assignMember($name, $value),
            'segment_ids' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->segment_ids = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
