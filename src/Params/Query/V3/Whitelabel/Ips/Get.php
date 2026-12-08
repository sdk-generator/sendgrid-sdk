<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Whitelabel\Ips;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'ip' => 'ip',
            'limit' => 'limit',
            'offset' => 'offset',
        ],
    ];

    protected const array VALIDATION = [
        'offset' => [
            'minimum' => 0,
        ],
    ];

    public ?string $ip;
    public ?int $limit;
    public ?int $offset {
        set {
            $this->assigning('offset', $value);
            $this->offset = $value;
        }
    }

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $ip = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $offset = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($ip !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ip = $ip;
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
