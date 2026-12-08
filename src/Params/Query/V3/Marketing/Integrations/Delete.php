<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Marketing\Integrations;

final class Delete extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'ids',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'ids' => 'ids',
        ],
    ];

    protected const array SERIALIZATION = [
        'ids' => 'multi',
    ];

    protected const array VALIDATION = [
        'ids' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
    ];

    /** @var list<string> */
    public array $ids;

    /**
     * @param list<string> $ids
     */
    public function __construct(array $ids)
    {
        $this->ids = $ids;
        $this->validateLevel('request');
    }
}
