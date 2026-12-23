<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\SendIps\Pools\ByPoolid\Ips\Get\Response200\Result;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListIpAssignedToIpPoolResponse200ResultItemPools;
use \SendGridSDK\Enums\Region6;

final class Item extends DTO
{
    public string $ip;

    public ListIpAssignedToIpPoolResponse200ResultItemPools $pools;

    public Region6 $region;
}
