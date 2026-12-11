<?php

declare(strict_types=1);

namespace SendGridSDK\Params\Query\V3\Subusers\Reputations;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?string $usernames;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $usernames = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($usernames !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->usernames = $usernames;
        }
        $this->validateLevel('request');
    }
}
