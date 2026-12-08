<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Asm\Groups;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'id' => 'id',
        ],
    ];

    public ?int $id;

    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $id = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($id !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->id = $id;
        }
        $this->validateLevel('request');
    }
}
