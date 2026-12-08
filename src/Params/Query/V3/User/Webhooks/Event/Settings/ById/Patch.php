<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\User\Webhooks\Event\Settings\ById;

final class Patch extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'include' => 'include_',
        ],
    ];

    protected const array PROPERTY_MAP = [
        'include' => 'include_',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'include_' => 'include',
    ];

    public ?string $include_;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $include_ = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($include_ !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->include_ = $include_;
        }
        $this->validateLevel('request');
    }
}
