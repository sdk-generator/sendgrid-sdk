<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Marketing\Segments\BySegmentId;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?bool $query_json;

    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $query_json = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($query_json !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->query_json = $query_json;
        }
        $this->validateLevel('request');
    }
}
