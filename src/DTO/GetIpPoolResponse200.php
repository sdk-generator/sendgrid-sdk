<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\{GetIpPoolResponse200IpCountByRegion, Strings};

final class GetIpPoolResponse200 extends DTO
{
    public string $id;

    public GetIpPoolResponse200IpCountByRegion $ip_count_by_region;

    public Strings $ips_preview;

    public string $name;

    public int $total_ip_count;
}
