<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\SendIps\Pools;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'after_key' => 'after_key',
            'include_region' => 'include_region',
            'ip' => 'ip',
            'limit' => 'limit',
            'region' => 'region',
        ],
    ];

    public ?int $after_key;
    public ?bool $include_region;
    public ?string $ip;
    public ?int $limit;
    public ?\SendGridSDK\Enums\Region7 $region;

    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $after_key = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $include_region = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $ip = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, \SendGridSDK\Enums\Region7|null|\SDKGenerator\Runtime\Omitted $region = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($after_key !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->after_key = $after_key;
        }
        if ($include_region !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->include_region = $include_region;
        }
        if ($ip !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ip = $ip;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($region !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->region = $region;
        }
        $this->validateLevel('request');
    }
}
