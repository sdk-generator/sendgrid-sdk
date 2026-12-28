<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\SendIps\Pools\ByPoolid\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;
use \SendGridSDK\Collections\V3\SendIps\Pools\ByPoolid\Get\Response200\IpCountByRegion;

final class Response200 extends DTO
{
    public string $id;

    public IpCountByRegion $ip_count_by_region;

    public Strings $ips_preview;

    public string $name;

    public int $total_ip_count;
}
