<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\SendIps\Ips\Get\Response200\Result\Item;
use \TypedArray\TypedCollection;

final class ListIpResponse200Result extends TypedCollection
{
    protected Item $type;
}
