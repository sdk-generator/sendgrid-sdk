<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Whitelabel\Domains\Subuser\All;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'username',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'username' => 'username',
        ],
    ];

    public string $username;

    public function __construct(string $username)
    {
        $this->username = $username;
        $this->validateLevel('request');
    }
}
