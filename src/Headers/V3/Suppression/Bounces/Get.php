<?php

declare(strict_types=1);

namespace SendGridSDK\Headers\V3\Suppression\Bounces;

final class Get extends \SDKGenerator\Runtime\Headers
{
    public const array REQUIRED_FIELDS = [
        'Accept',
    ];

    public string $Accept;
    #[\SDKGenerator\Runtime\Wire('on-behalf-of')]
    public ?string $onBehalfOf;

    public function __construct(string $Accept, string|null|\SDKGenerator\Runtime\Omitted $onBehalfOf = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->Accept = $Accept;
        if ($onBehalfOf !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->onBehalfOf = $onBehalfOf;
        }
        $this->validateLevel('request');
    }
}
