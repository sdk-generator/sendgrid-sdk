<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Whitelabel\Domains\DefaultResource;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'domain' => 'domain',
        ],
    ];

    public ?string $domain;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $domain = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($domain !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->domain = $domain;
        }
        $this->validateLevel('request');
    }
}
