<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\V3\SendIps\Ips\ByIp\Get\Response200;

use \SendGridSDK\DTOs\V3\SendIps\Ips\ByIp\Get\Response200\Pools\Item;
use \TypedArray\TypedCollection;

final class Pools extends TypedCollection
{
    protected Item $type;
}
