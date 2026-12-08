<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Designs\PreBuilts;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'page_size' => 'page_size',
            'page_token' => 'page_token',
            'summary' => 'summary',
        ],
    ];

    protected const array VALIDATION = [
        'page_size' => [
            'minimum' => 0,
        ],
    ];

    public ?int $page_size {
        set {
            $this->assigning('page_size', $value);
            $this->page_size = $value;
        }
    }
    public ?string $page_token;
    public ?bool $summary;

    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $page_size = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $page_token = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $summary = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($page_size !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page_size = $page_size;
        }
        if ($page_token !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page_token = $page_token;
        }
        if ($summary !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->summary = $summary;
        }
        $this->validateLevel('request');
    }
}
