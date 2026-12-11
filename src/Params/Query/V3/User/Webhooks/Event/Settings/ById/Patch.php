<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\User\Webhooks\Event\Settings\ById;

final class Patch extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?string $include;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $include = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($include !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->include = $include;
        }
        $this->validateLevel('request');
    }
}
