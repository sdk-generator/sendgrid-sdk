<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Clients\ByClientType\Stats;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'start_date',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'aggregated_by' => 'aggregated_by',
            'end_date' => 'end_date',
            'start_date' => 'start_date',
        ],
    ];

    public ?\SendGridSDK\Enums\Aggregated\By2 $aggregated_by;
    public ?string $end_date;
    public string $start_date;

    public function __construct(string $start_date, \SendGridSDK\Enums\Aggregated\By2|null|\SDKGenerator\Runtime\Omitted $aggregated_by = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $end_date = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($aggregated_by !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->aggregated_by = $aggregated_by;
        }
        if ($end_date !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->end_date = $end_date;
        }
        $this->start_date = $start_date;
        $this->validateLevel('request');
    }
}
