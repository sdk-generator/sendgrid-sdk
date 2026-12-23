<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\SendIps\Ips\Get\Response200\Result\Item\Pools\Item;
use \TypedArray\TypedCollection;

final class ListIpResponse200ResultItemPools extends TypedCollection
{
    protected Item $type;
}
