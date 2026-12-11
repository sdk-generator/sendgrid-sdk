<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Marketing\Stats\Singlesends\ById;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    protected const array SERIALIZATION = [
        'group_by' => 'csv',
    ];

    protected const array VALIDATION = [
        'group_by' => [
            'items' => [
                'type' => 'string',
                'rules' => [
                    'enum' => [
                        'ab_phase',
                        'ab_variation',
                    ],
                ],
            ],
        ],
        'page_size' => [
            'minimum' => 1,
            'maximum' => 50,
        ],
    ];

    public ?\SendGridSDK\Enums\StatsAggregatedByEnum $aggregated_by;
    public ?string $end_date;
    /** @var list<string>|null */
    public ?array $group_by;
    public ?int $page_size {
        set {
            $this->assigning('page_size', $value);
            $this->page_size = $value;
        }
    }
    public ?string $page_token;
    public ?string $start_date;
    public ?string $timezone;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $group_by
     */
    public function __construct(\SendGridSDK\Enums\StatsAggregatedByEnum|null|\SDKGenerator\Runtime\Omitted $aggregated_by = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $end_date = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $group_by = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page_size = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $page_token = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $start_date = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $timezone = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($aggregated_by !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->aggregated_by = $aggregated_by;
        }
        if ($end_date !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->end_date = $end_date;
        }
        if ($group_by !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->group_by = $group_by;
        }
        if ($page_size !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page_size = $page_size;
        }
        if ($page_token !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page_token = $page_token;
        }
        if ($start_date !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->start_date = $start_date;
        }
        if ($timezone !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->timezone = $timezone;
        }
        $this->validateLevel('request');
    }
}
