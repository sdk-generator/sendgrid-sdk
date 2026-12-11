<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Whitelabel\Domains\Subuser\All;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'username',
    ];

    protected const bool USES_WIRE_ATTRIBUTES = false;

    public string $username;

    public function __construct(string $username)
    {
        $this->username = $username;
        $this->validateLevel('request');
    }
}
