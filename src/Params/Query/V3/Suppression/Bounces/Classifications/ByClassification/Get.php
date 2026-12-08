<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Suppression\Bounces\Classifications\ByClassification;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'end_date' => 'end_date',
            'start_date' => 'start_date',
        ],
    ];

    public ?string $end_date;
    public ?string $start_date;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $end_date = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $start_date = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($end_date !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->end_date = $end_date;
        }
        if ($start_date !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->start_date = $start_date;
        }
        $this->validateLevel('request');
    }
}
