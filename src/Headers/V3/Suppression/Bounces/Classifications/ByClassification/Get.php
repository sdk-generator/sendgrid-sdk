<?php

declare(strict_types=1);

namespace SendGridSDK\Headers\V3\Suppression\Bounces\Classifications\ByClassification;

final class Get extends \SDKGenerator\Runtime\Headers
{
    public const array REQUIRED_FIELDS = [
        'Accept',
    ];
    public const array OPERATION_FIELDS = [
        'header' => [
            'Accept' => 'Accept',
            'on-behalf-of' => 'onBehalfOf',
        ],
    ];

    protected const array PROPERTY_MAP = [
        'on-behalf-of' => 'onBehalfOf',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'onBehalfOf' => 'on-behalf-of',
    ];

    public \SendGridSDK\Enums\Accept1 $Accept;
    public ?string $onBehalfOf;

    public function __construct(\SendGridSDK\Enums\Accept1 $Accept, string|null|\SDKGenerator\Runtime\Omitted $onBehalfOf = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->Accept = $Accept;
        if ($onBehalfOf !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->onBehalfOf = $onBehalfOf;
        }
        $this->validateLevel('request');
    }
}
