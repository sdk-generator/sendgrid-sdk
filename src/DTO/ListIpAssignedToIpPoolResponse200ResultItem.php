<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListIpAssignedToIpPoolResponse200ResultItemPools;
use \SendGridSDK\Enums\IpAddressManagementItems;

final class ListIpAssignedToIpPoolResponse200ResultItem extends DTO
{
    public string $ip;

    public ListIpAssignedToIpPoolResponse200ResultItemPools $pools;

    public IpAddressManagementItems $region;
}
