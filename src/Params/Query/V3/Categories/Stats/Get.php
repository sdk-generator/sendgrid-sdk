<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Categories\Stats;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'categories',
        'start_date',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'aggregated_by' => 'aggregated_by',
            'categories' => 'categories',
            'end_date' => 'end_date',
            'start_date' => 'start_date',
        ],
    ];

    public ?\SendGridSDK\Enums\StatsAggregatedBy $aggregated_by;
    public string $categories;
    public ?string $end_date;
    public string $start_date;

    public function __construct(string $categories, string $start_date, \SendGridSDK\Enums\StatsAggregatedBy|null|\SDKGenerator\Runtime\Omitted $aggregated_by = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $end_date = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($aggregated_by !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->aggregated_by = $aggregated_by;
        }
        $this->categories = $categories;
        if ($end_date !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->end_date = $end_date;
        }
        $this->start_date = $start_date;
        $this->validateLevel('request');
    }
}
