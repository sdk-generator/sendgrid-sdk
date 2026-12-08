<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Ips;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'exclude_whitelabels' => 'exclude_whitelabels',
            'ip' => 'ip',
            'limit' => 'limit',
            'offset' => 'offset',
            'sort_by_direction' => 'sort_by_direction',
            'subuser' => 'subuser',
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

    public ?bool $exclude_whitelabels;
    public ?string $ip;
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
    public ?\SendGridSDK\Enums\SortBy\Direction $sort_by_direction;
    public ?string $subuser;

    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $exclude_whitelabels = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $ip = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $offset = \SDKGenerator\Runtime\Omitted::Value, \SendGridSDK\Enums\SortBy\Direction|null|\SDKGenerator\Runtime\Omitted $sort_by_direction = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $subuser = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($exclude_whitelabels !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->exclude_whitelabels = $exclude_whitelabels;
        }
        if ($ip !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ip = $ip;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($offset !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->offset = $offset;
        }
        if ($sort_by_direction !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sort_by_direction = $sort_by_direction;
        }
        if ($subuser !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->subuser = $subuser;
        }
        $this->validateLevel('request');
    }
}
