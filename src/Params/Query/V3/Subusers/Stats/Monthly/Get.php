<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Subusers\Stats\Monthly;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'date',
    ];

    protected const bool USES_WIRE_ATTRIBUTES = false;

    public string $date;
    public ?int $limit;
    public ?int $offset;
    public ?\SendGridSDK\Enums\DirectionEnum $sort_by_direction;
    public ?\SendGridSDK\Enums\MetricEnum $sort_by_metric;
    public ?string $subuser;

    public function __construct(string $date, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $offset = \SDKGenerator\Runtime\Omitted::Value, \SendGridSDK\Enums\DirectionEnum|null|\SDKGenerator\Runtime\Omitted $sort_by_direction = \SDKGenerator\Runtime\Omitted::Value, \SendGridSDK\Enums\MetricEnum|null|\SDKGenerator\Runtime\Omitted $sort_by_metric = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $subuser = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->date = $date;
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
        if ($subuser !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->subuser = $subuser;
        }
        $this->validateLevel('request');
    }
}
