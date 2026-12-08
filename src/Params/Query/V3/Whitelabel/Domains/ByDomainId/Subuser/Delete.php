<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Whitelabel\Domains\ByDomainId\Subuser;

final class Delete extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'username' => 'username',
        ],
    ];

    public ?string $username;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $username = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($username !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->username = $username;
        }
        $this->validateLevel('request');
    }
}
