<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Categories\Stats\Sums;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'start_date',
    ];

    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?\SendGridSDK\Enums\By1Enum $aggregated_by;
    public ?string $end_date;
    public ?int $limit;
    public ?int $offset;
    public ?\SendGridSDK\Enums\DirectionEnum $sort_by_direction;
    public ?string $sort_by_metric;
    public string $start_date;

    public function __construct(string $start_date, \SendGridSDK\Enums\By1Enum|null|\SDKGenerator\Runtime\Omitted $aggregated_by = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $end_date = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $offset = \SDKGenerator\Runtime\Omitted::Value, \SendGridSDK\Enums\DirectionEnum|null|\SDKGenerator\Runtime\Omitted $sort_by_direction = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $sort_by_metric = \SDKGenerator\Runtime\Omitted::Value)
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
        if ($sort_by_direction !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sort_by_direction = $sort_by_direction;
        }
        if ($sort_by_metric !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sort_by_metric = $sort_by_metric;
        }
        $this->start_date = $start_date;
        $this->validateLevel('request');
    }
}
