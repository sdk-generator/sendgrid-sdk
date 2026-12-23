<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\SendIps\Ips\ByIp\Get\Response200\Pools\Item;
use \TypedArray\TypedCollection;

final class GetIpResponse200Pools extends TypedCollection
{
    protected Item $type;
}
