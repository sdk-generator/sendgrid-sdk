<?php

declare(strict_types=1);

namespace SendGridSDK\Headers\V3\Contactdb\Lists\ByListId\Recipients\ByRecipientId;

final class Delete extends \SDKGenerator\Runtime\Headers
{
    #[\SDKGenerator\Runtime\Wire('on-behalf-of')]
    public ?string $onBehalfOf;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $onBehalfOf = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($onBehalfOf !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->onBehalfOf = $onBehalfOf;
        }
        $this->validateLevel('request');
    }
}
