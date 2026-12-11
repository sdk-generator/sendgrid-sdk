<?php

declare(strict_types=1);

namespace SendGridSDK\Headers\V3\Suppression\Bounces\Classifications\ByClassification;

final class Get extends \SDKGenerator\Runtime\Headers
{
    public const array REQUIRED_FIELDS = [
        'Accept',
    ];

    public \SendGridSDK\Enums\AcceptEnum $Accept;
    #[\SDKGenerator\Runtime\Wire('on-behalf-of')]
    public ?string $onBehalfOf;

    public function __construct(\SendGridSDK\Enums\AcceptEnum $Accept, string|null|\SDKGenerator\Runtime\Omitted $onBehalfOf = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->Accept = $Accept;
        if ($onBehalfOf !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->onBehalfOf = $onBehalfOf;
        }
        $this->validateLevel('request');
    }
}
