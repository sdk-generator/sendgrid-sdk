<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Contactdb\Segments\BySegmentId\Recipients;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?int $page;
    public ?int $page_size;

    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page_size = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($page !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page = $page;
        }
        if ($page_size !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page_size = $page_size;
        }
        $this->validateLevel('request');
    }
}
