<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\SendIps\Pools\ByPoolid\Ips;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public int $after_key;

    public bool $include_region;

    public int $limit;
}
