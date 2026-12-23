<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\SendIps\Pools\ByPoolid\Get\Response200\IpCountByRegion;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\Region5;

final class Item extends DTO
{
    public int $count;

    public Region5 $region;
}
