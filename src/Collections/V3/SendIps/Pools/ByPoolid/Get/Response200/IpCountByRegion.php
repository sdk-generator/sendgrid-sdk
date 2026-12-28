<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\V3\SendIps\Pools\ByPoolid\Get\Response200;

use \SendGridSDK\DTOs\V3\SendIps\Pools\ByPoolid\Get\Response200\IpCountByRegion\Item;
use \TypedArray\TypedCollection;

final class IpCountByRegion extends TypedCollection
{
    protected Item $type;
}
