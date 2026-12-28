<?php
declare(strict_types=1);

namespace SendGridSDK\Path\V3\Whitelabel\Domains\ById\Ips;

use \SDKRuntime\Request\UriParams;

final class ByIp extends UriParams
{
    public int $id;

    public string $ip;
}
