<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Marketing\Segments\Resource20;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'ids' => 'ids',
            'no_parent_list_id' => 'no_parent_list_id',
            'parent_list_ids' => 'parent_list_ids',
        ],
    ];

    protected const array SERIALIZATION = [
        'ids' => 'multi',
    ];

    protected const array VALIDATION = [
        'ids' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
    ];

    /** @var list<string>|null */
    public ?array $ids;
    public ?bool $no_parent_list_id;
    public ?string $parent_list_ids;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $ids
     */
    public function __construct(array|null|\SDKGenerator\Runtime\Omitted $ids = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $no_parent_list_id = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $parent_list_ids = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($ids !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ids = $ids;
        }
        if ($no_parent_list_id !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->no_parent_list_id = $no_parent_list_id;
        }
        if ($parent_list_ids !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->parent_list_ids = $parent_list_ids;
        }
        $this->validateLevel('request');
    }
}
