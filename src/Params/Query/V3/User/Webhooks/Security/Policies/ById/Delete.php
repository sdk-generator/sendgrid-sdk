<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\User\Webhooks\Security\Policies\ById;

final class Delete extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?bool $force;

    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $force = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($force !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->force = $force;
        }
        $this->validateLevel('request');
    }
}
