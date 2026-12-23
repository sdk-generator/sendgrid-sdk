<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\SendIps\Pools\ByPoolid\Get\Response200\IpCountByRegion\Item;
use \TypedArray\TypedCollection;

final class GetIpPoolResponse200IpCountByRegion extends TypedCollection
{
    protected Item $type;
}
