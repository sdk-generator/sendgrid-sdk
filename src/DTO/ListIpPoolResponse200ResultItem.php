<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Items;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\{ListIpPoolResponse200ResultItemRegions, Strings};

final class ListIpPoolResponse200ResultItem extends DTO
{
    public string $id;

    #[Items(max: 10)]
    public Strings $ips_preview;

    public string $name;

    public ListIpPoolResponse200ResultItemRegions $regions;

    public int $total_ip_count;
}
