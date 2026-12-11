<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Contactdb\Recipients\Search;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    #[\SDKGenerator\Runtime\Wire('{field_name}')]
    public ?string $Field_name;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $Field_name = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($Field_name !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Field_name = $Field_name;
        }
        $this->validateLevel('request');
    }
}
