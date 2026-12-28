<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\SendIps\Pools\ByPoolid;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public bool $include_region;
}
