<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\SendIps\Pools\ByPoolid;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'include_region' => 'include_region',
        ],
    ];

    public ?bool $include_region;

    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $include_region = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($include_region !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->include_region = $include_region;
        }
        $this->validateLevel('request');
    }
}
