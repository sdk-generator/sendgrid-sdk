<?php
declare(strict_types=1);

namespace SendGridSDK\Query\V3\SendIps\Pools;

use \SDKRuntime\Request\QueryParams;
use \SendGridSDK\Enums\Region7;

final class Get extends QueryParams
{
    public int $after_key;

    public bool $include_region;

    public string $ip;

    public int $limit;

    public Region7 $region;
}
