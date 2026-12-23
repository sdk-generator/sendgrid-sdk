<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\SendIps\Pools\ByPoolid\Ips\Get\Response200\Result\Item;
use \TypedArray\TypedCollection;

final class ListIpAssignedToIpPoolResponse200Result extends TypedCollection
{
    protected Item $type;
}
