<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Marketing\Lists;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'page_size' => 'page_size',
            'page_token' => 'page_token',
        ],
    ];

    protected const array VALIDATION = [
        'page_size' => [
            'minimum' => 1,
            'maximum' => 1000,
        ],
    ];

    public ?float $page_size {
        set {
            $this->assigning('page_size', $value);
            $this->page_size = $value;
        }
    }
    public ?string $page_token;

    public function __construct(float|null|\SDKGenerator\Runtime\Omitted $page_size = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $page_token = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($page_size !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page_size = $page_size;
        }
        if ($page_token !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page_token = $page_token;
        }
        $this->validateLevel('request');
    }
}
