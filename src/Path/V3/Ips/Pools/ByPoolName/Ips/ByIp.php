<?php
declare(strict_types=1);

namespace SendGridSDK\Path\V3\Ips\Pools\ByPoolName\Ips;

use \SDKRuntime\Request\UriParams;

final class ByIp extends UriParams
{
    public string $ip;

    public string $pool_name;
}
