<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Sso\Integrations\ById;

final class Patch extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?bool $si;

    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $si = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($si !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->si = $si;
        }
        $this->validateLevel('request');
    }
}
