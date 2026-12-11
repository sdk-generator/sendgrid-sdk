<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Logs\BySgMessageId;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?string $subuser;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $subuser = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($subuser !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->subuser = $subuser;
        }
        $this->validateLevel('request');
    }
}
