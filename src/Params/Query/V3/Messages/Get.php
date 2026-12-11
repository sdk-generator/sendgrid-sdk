<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Messages;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'query',
    ];

    protected const bool USES_WIRE_ATTRIBUTES = false;

    protected const array VALIDATION = [
        'limit' => [
            'minimum' => 1,
            'maximum' => 1000,
        ],
    ];

    public ?float $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }
    public string $query;

    public function __construct(string $query, float|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        $this->query = $query;
        $this->validateLevel('request');
    }
}
