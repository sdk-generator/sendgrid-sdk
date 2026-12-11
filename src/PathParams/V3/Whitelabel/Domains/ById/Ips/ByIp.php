<?php

declare(strict_types=1);

namespace SendGridSDK\PathParams\V3\Whitelabel\Domains\ById\Ips;

final class ByIp extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'id',
        'ip',
    ];

    public int $id;
    public string $ip;

    public function __construct(int $id, string $ip)
    {
        $this->id = $id;
        $this->ip = $ip;
        $this->validateLevel('request');
    }
}
