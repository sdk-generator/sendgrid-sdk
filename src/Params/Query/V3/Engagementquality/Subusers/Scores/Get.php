<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Engagementquality\Subusers\Scores;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'date',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'after_key' => 'after_key',
            'date' => 'date',
            'limit' => 'limit',
        ],
    ];

    protected const array VALIDATION = [
        'limit' => [
            'minimum' => 0,
            'maximum' => 1000,
        ],
    ];

    public ?int $after_key;
    public string $date;
    public ?int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }

    public function __construct(string $date, int|null|\SDKGenerator\Runtime\Omitted $after_key = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($after_key !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->after_key = $after_key;
        }
        $this->date = $date;
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        $this->validateLevel('request');
    }
}
