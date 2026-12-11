<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Marketing\Lists\ById;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?bool $contact_sample;

    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $contact_sample = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($contact_sample !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->contact_sample = $contact_sample;
        }
        $this->validateLevel('request');
    }
}
