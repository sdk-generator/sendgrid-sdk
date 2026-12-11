<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\SendIps\Ips\ByIp\Subusers;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    protected const array VALIDATION = [
        'limit' => [
            'maximum' => 100,
        ],
    ];

    public ?int $after_key;
    public ?int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }

    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $after_key = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($after_key !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->after_key = $after_key;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        $this->validateLevel('request');
    }
}
