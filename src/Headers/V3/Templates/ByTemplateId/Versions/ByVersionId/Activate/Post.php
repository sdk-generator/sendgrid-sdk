<?php

declare(strict_types=1);

namespace SendGridSDK\Headers\V3\Templates\ByTemplateId\Versions\ByVersionId\Activate;

final class Post extends \SDKGenerator\Runtime\Headers
{
    public const array OPERATION_FIELDS = [
        'header' => [
            'on-behalf-of' => 'onBehalfOf',
        ],
    ];

    protected const array PROPERTY_MAP = [
        'on-behalf-of' => 'onBehalfOf',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'onBehalfOf' => 'on-behalf-of',
    ];

    public ?string $onBehalfOf;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $onBehalfOf = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($onBehalfOf !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->onBehalfOf = $onBehalfOf;
        }
        $this->validateLevel('request');
    }
}
