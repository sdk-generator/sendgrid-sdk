<?php
declare(strict_types=1);

namespace SendGridSDK\Query;

use \SDKRuntime\Request\QueryParams;
use \SendGridSDK\Enums\IpAddressManagementRegion1;

final class ListIpPoolQuery extends QueryParams
{
    public int $after_key;

    public bool $include_region;

    public string $ip;

    public int $limit;

    public IpAddressManagementRegion1 $region;
}
