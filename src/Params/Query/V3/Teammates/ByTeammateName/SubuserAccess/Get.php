<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Teammates\ByTeammateName\SubuserAccess;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'after_subuser_id' => 'after_subuser_id',
            'limit' => 'limit',
            'username' => 'username',
        ],
    ];

    public ?int $after_subuser_id;
    public ?int $limit;
    public ?string $username;

    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $after_subuser_id = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $username = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($after_subuser_id !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->after_subuser_id = $after_subuser_id;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($username !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->username = $username;
        }
        $this->validateLevel('request');
    }
}
