<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\VerifiedSenders;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?int $id;
    public ?float $lastSeenID;
    public ?float $limit;

    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $id = \SDKGenerator\Runtime\Omitted::Value, float|null|\SDKGenerator\Runtime\Omitted $lastSeenID = \SDKGenerator\Runtime\Omitted::Value, float|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($id !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->id = $id;
        }
        if ($lastSeenID !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->lastSeenID = $lastSeenID;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        $this->validateLevel('request');
    }
}
