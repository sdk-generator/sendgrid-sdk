<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Subusers\Reputations;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'usernames' => 'usernames',
        ],
    ];

    public ?string $usernames;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $usernames = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($usernames !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->usernames = $usernames;
        }
        $this->validateLevel('request');
    }
}
