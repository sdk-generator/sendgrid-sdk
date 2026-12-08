<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Logs\BySgMessageId;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'subuser' => 'subuser',
        ],
    ];

    public ?string $subuser;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $subuser = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($subuser !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->subuser = $subuser;
        }
        $this->validateLevel('request');
    }
}
