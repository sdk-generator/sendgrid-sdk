<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Marketing\Segments\BySegmentId;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'query_json' => 'query_json',
        ],
    ];

    public ?bool $query_json;

    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $query_json = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($query_json !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->query_json = $query_json;
        }
        $this->validateLevel('request');
    }
}
