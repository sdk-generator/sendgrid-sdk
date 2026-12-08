<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\User\Webhooks\Parse\Stats;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'start_date',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'aggregated_by' => 'aggregated_by',
            'end_date' => 'end_date',
            'limit' => 'limit',
            'offset' => 'offset',
            'start_date' => 'start_date',
        ],
    ];

    public ?\SendGridSDK\Enums\WebhooksAggregatedBy $aggregated_by;
    public ?string $end_date;
    public ?string $limit;
    public ?string $offset;
    public string $start_date;

    public function __construct(string $start_date, \SendGridSDK\Enums\WebhooksAggregatedBy|null|\SDKGenerator\Runtime\Omitted $aggregated_by = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $end_date = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $offset = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($aggregated_by !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->aggregated_by = $aggregated_by;
        }
        if ($end_date !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->end_date = $end_date;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($offset !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->offset = $offset;
        }
        $this->start_date = $start_date;
        $this->validateLevel('request');
    }
}
