<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Marketing\Stats\Automations;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'automation_ids' => 'automation_ids',
            'page_size' => 'page_size',
            'page_token' => 'page_token',
        ],
    ];

    protected const array SERIALIZATION = [
        'automation_ids' => 'csv',
    ];

    protected const array VALIDATION = [
        'automation_ids' => [
            'minItems' => 1,
            'maxItems' => 25,
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
        'page_size' => [
            'minimum' => 1,
            'maximum' => 50,
        ],
    ];

    /** @var list<string>|null */
    public ?array $automation_ids;
    public ?int $page_size {
        set {
            $this->assigning('page_size', $value);
            $this->page_size = $value;
        }
    }
    public ?string $page_token;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $automation_ids
     */
    public function __construct(array|null|\SDKGenerator\Runtime\Omitted $automation_ids = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page_size = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $page_token = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($automation_ids !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->automation_ids = $automation_ids;
        }
        if ($page_size !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page_size = $page_size;
        }
        if ($page_token !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page_token = $page_token;
        }
        $this->validateLevel('request');
    }
}
