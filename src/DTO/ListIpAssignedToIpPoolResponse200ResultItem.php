<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListIpAssignedToIpPoolResponse200ResultItemPools;
use \SendGridSDK\Enums\Region6;

final class ListIpAssignedToIpPoolResponse200ResultItem extends DTO
{
    public string $ip;

    public ListIpAssignedToIpPoolResponse200ResultItemPools $pools;

    public Region6 $region;
}
