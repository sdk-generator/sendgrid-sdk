<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Categories;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'category' => 'category',
            'limit' => 'limit',
            'offset' => 'offset',
        ],
    ];

    protected const array VALIDATION = [
        'limit' => [
            'minimum' => 1,
        ],
        'offset' => [
            'minimum' => 0,
        ],
    ];

    public ?string $category;
    public ?int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }
    public ?int $offset {
        set {
            $this->assigning('offset', $value);
            $this->offset = $value;
        }
    }

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $category = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $offset = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($category !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->category = $category;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($offset !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->offset = $offset;
        }
        $this->validateLevel('request');
    }
}
