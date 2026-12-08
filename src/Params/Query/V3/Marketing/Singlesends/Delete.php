<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Marketing\Singlesends;

final class Delete extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'ids' => 'ids',
        ],
    ];

    protected const array SERIALIZATION = [
        'ids' => 'csv',
    ];

    protected const array VALIDATION = [
        'ids' => [
            'minItems' => 1,
            'maxItems' => 50,
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
    ];

    /** @var list<string>|null */
    public ?array $ids;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $ids
     */
    public function __construct(array|null|\SDKGenerator\Runtime\Omitted $ids = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($ids !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ids = $ids;
        }
        $this->validateLevel('request');
    }
}
