<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\IpAddressManagementItems;

final class GetIpPoolResponse200IpCountByRegionItem extends DTO
{
    public int $count;

    public IpAddressManagementItems $region;
}
