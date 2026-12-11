<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Templates;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'page_size',
    ];

    protected const bool USES_WIRE_ATTRIBUTES = false;

    protected const array VALIDATION = [
        'page_size' => [
            'minimum' => 1,
            'maximum' => 200,
        ],
    ];

    public ?\SendGridSDK\Enums\GenerationsEnum $generations;
    public float $page_size {
        set {
            $this->assigning('page_size', $value);
            $this->page_size = $value;
        }
    }
    public ?string $page_token;

    public function __construct(float $page_size, \SendGridSDK\Enums\GenerationsEnum|null|\SDKGenerator\Runtime\Omitted $generations = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $page_token = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($generations !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->generations = $generations;
        }
        $this->page_size = $page_size;
        if ($page_token !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page_token = $page_token;
        }
        $this->validateLevel('request');
    }
}
