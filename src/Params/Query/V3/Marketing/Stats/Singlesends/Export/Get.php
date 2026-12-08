<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Marketing\Stats\Singlesends\Export;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'ids' => 'ids',
            'timezone' => 'timezone',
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
    public ?string $timezone;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $ids
     */
    public function __construct(array|null|\SDKGenerator\Runtime\Omitted $ids = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $timezone = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($ids !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ids = $ids;
        }
        if ($timezone !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->timezone = $timezone;
        }
        $this->validateLevel('request');
    }
}
