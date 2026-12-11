<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Whitelabel\Domains;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    protected const array VALIDATION = [
        'offset' => [
            'minimum' => 0,
        ],
    ];

    public ?string $domain;
    public ?bool $exclude_subusers;
    public ?int $limit;
    public ?int $offset {
        set {
            $this->assigning('offset', $value);
            $this->offset = $value;
        }
    }
    public ?string $username;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $domain = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $exclude_subusers = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $offset = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $username = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($domain !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->domain = $domain;
        }
        if ($exclude_subusers !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->exclude_subusers = $exclude_subusers;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($offset !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->offset = $offset;
        }
        if ($username !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->username = $username;
        }
        $this->validateLevel('request');
    }
}
