<?php

declare(strict_types=1);

namespace SendGridSDK\PathParams\V3\Ips\Pools\ByPoolName\Ips;

final class ByIp extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'ip',
        'pool_name',
    ];

    public string $ip;
    public string $pool_name;

    public function __construct(string $ip, string $pool_name)
    {
        $this->ip = $ip;
        $this->pool_name = $pool_name;
        $this->validateLevel('request');
    }
}
