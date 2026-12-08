<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Marketing\Stats\Singlesends;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'page_size' => 'page_size',
            'page_token' => 'page_token',
            'singlesend_ids' => 'singlesend_ids',
        ],
    ];

    protected const array SERIALIZATION = [
        'singlesend_ids' => 'csv',
    ];

    protected const array VALIDATION = [
        'page_size' => [
            'minimum' => 1,
            'maximum' => 50,
        ],
        'singlesend_ids' => [
            'minItems' => 1,
            'maxItems' => 25,
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
    ];

    public ?int $page_size {
        set {
            $this->assigning('page_size', $value);
            $this->page_size = $value;
        }
    }
    public ?string $page_token;
    /** @var list<string>|null */
    public ?array $singlesend_ids;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $singlesend_ids
     */
    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $page_size = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $page_token = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $singlesend_ids = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($page_size !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page_size = $page_size;
        }
        if ($page_token !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page_token = $page_token;
        }
        if ($singlesend_ids !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->singlesend_ids = $singlesend_ids;
        }
        $this->validateLevel('request');
    }
}
