<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Geo\Stats;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'start_date',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'aggregated_by' => 'aggregated_by',
            'country' => 'country',
            'end_date' => 'end_date',
            'start_date' => 'start_date',
        ],
    ];

    public ?\SendGridSDK\Enums\Aggregated\By3 $aggregated_by;
    public ?\SendGridSDK\Enums\Country $country;
    public ?string $end_date;
    public string $start_date;

    public function __construct(string $start_date, \SendGridSDK\Enums\Aggregated\By3|null|\SDKGenerator\Runtime\Omitted $aggregated_by = \SDKGenerator\Runtime\Omitted::Value, \SendGridSDK\Enums\Country|null|\SDKGenerator\Runtime\Omitted $country = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $end_date = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($aggregated_by !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->aggregated_by = $aggregated_by;
        }
        if ($country !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->country = $country;
        }
        if ($end_date !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->end_date = $end_date;
        }
        $this->start_date = $start_date;
        $this->validateLevel('request');
    }
}
