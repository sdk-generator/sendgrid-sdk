<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\SendIps\Ips;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'after_key' => 'after_key',
            'before_key' => 'before_key',
            'end_added_at' => 'end_added_at',
            'include_region' => 'include_region',
            'ip' => 'ip',
            'is_enabled' => 'is_enabled',
            'is_leased' => 'is_leased',
            'is_parent_assigned' => 'is_parent_assigned',
            'limit' => 'limit',
            'pool' => 'pool',
            'region' => 'region',
            'start_added_at' => 'start_added_at',
        ],
    ];

    public ?int $after_key;
    public ?string $before_key;
    public ?int $end_added_at;
    public ?bool $include_region;
    public ?string $ip;
    public ?bool $is_enabled;
    public ?bool $is_leased;
    public ?bool $is_parent_assigned;
    public ?int $limit;
    public ?string $pool;
    public ?\SendGridSDK\Enums\Region7 $region;
    public ?int $start_added_at;

    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $after_key = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $before_key = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $end_added_at = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $include_region = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $ip = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $is_enabled = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $is_leased = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $is_parent_assigned = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $pool = \SDKGenerator\Runtime\Omitted::Value, \SendGridSDK\Enums\Region7|null|\SDKGenerator\Runtime\Omitted $region = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $start_added_at = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($after_key !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->after_key = $after_key;
        }
        if ($before_key !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->before_key = $before_key;
        }
        if ($end_added_at !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->end_added_at = $end_added_at;
        }
        if ($include_region !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->include_region = $include_region;
        }
        if ($ip !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ip = $ip;
        }
        if ($is_enabled !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->is_enabled = $is_enabled;
        }
        if ($is_leased !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->is_leased = $is_leased;
        }
        if ($is_parent_assigned !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->is_parent_assigned = $is_parent_assigned;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($pool !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->pool = $pool;
        }
        if ($region !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->region = $region;
        }
        if ($start_added_at !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->start_added_at = $start_added_at;
        }
        $this->validateLevel('request');
    }
}
