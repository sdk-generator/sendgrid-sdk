<?php

declare(strict_types=1);

namespace SendGridSDK\DTOs\Singlesend\Request;

final class SendToDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'list_ids' => [
            'maxItems' => 50,
        ],
        'segment_ids' => [
            'maxItems' => 10,
        ],
    ];

    /**
     * Set to `true` to send to All Contacts. If set to `false`, at least one `list_ids` or `segment_ids` value must be provided before the Single Send is scheduled to be sent to recipients.
     */
    public bool $all;
    /**
     * The recipient List IDs that will receive the Single Send.
     */
    public \TypedArray\StringArray $list_ids {
        set {
            $this->assigning('list_ids', $value);
            $this->list_ids = $value;
        }
    }
    /**
     * The recipient Segment IDs that will receive the Single Send.
     */
    public \TypedArray\StringArray $segment_ids {
        set {
            $this->assigning('segment_ids', $value);
            $this->segment_ids = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'all' => is_bool($value) ? $this->all = $value : parent::assignMember($name, $value),
            'list_ids' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->list_ids = $list : parent::assignMember($name, $value),
            'segment_ids' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->segment_ids = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
