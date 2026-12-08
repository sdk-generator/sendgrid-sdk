<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Suppression\InvalidEmails;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'email' => 'email',
            'end_time' => 'end_time',
            'limit' => 'limit',
            'offset' => 'offset',
            'start_time' => 'start_time',
        ],
    ];

    protected const array VALIDATION = [
        'limit' => [
            'minimum' => 1,
            'maximum' => 500,
        ],
        'offset' => [
            'minimum' => 0,
        ],
    ];

    public ?string $email;
    public ?int $end_time;
    public ?int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }
    public ?int $offset {
        set {
            $this->assigning('offset', $value);
            $this->offset = $value;
        }
    }
    public ?int $start_time;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $email = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $end_time = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $offset = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $start_time = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($email !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->email = $email;
        }
        if ($end_time !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->end_time = $end_time;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($offset !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->offset = $offset;
        }
        if ($start_time !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->start_time = $start_time;
        }
        $this->validateLevel('request');
    }
}
