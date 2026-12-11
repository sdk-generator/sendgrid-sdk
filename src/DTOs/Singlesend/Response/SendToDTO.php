<?php

declare(strict_types=1);

namespace SendGridSDK\DTOs\Singlesend\Response;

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
     * If this property is set to `true`, the Single Send will be sent to all of your contacts. If it's set to `false`, at least one `list_ids` or `segment_ids` value must be provided before the Single Send is scheduled to be sent.
     */
    public bool $all;
    /**
     * The IDs of each contact list to which the Single Send will be sent.
     */
    public \TypedArray\StringArray $list_ids {
        set {
            $this->assigning('list_ids', $value);
            $this->list_ids = $value;
        }
    }
    /**
     * The IDs of each segment to which the Single Send will be sent.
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
