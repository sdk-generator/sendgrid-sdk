<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Messages\Download;

final class Post extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?string $query;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $query = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($query !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->query = $query;
        }
        $this->validateLevel('request');
    }
}
