<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Subusers;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'include_region' => 'include_region',
            'limit' => 'limit',
            'offset' => 'offset',
            'region' => 'region',
            'username' => 'username',
        ],
    ];

    protected const array VALIDATION = [
        'offset' => [
            'minimum' => 0,
        ],
    ];

    public ?bool $include_region;
    public ?int $limit;
    public ?int $offset {
        set {
            $this->assigning('offset', $value);
            $this->offset = $value;
        }
    }
    public ?\SendGridSDK\Enums\Subusers\Region $region;
    public ?string $username;

    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $include_region = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $offset = \SDKGenerator\Runtime\Omitted::Value, \SendGridSDK\Enums\Subusers\Region|null|\SDKGenerator\Runtime\Omitted $region = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $username = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($include_region !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->include_region = $include_region;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($offset !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->offset = $offset;
        }
        if ($region !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->region = $region;
        }
        if ($username !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->username = $username;
        }
        $this->validateLevel('request');
    }
}
