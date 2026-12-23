<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Ips\Remaining\Get\Response200\Results\Item;
use \TypedArray\TypedCollection;

final class ListRemainingIpCountResponse200Results extends TypedCollection
{
    protected Item $type;
}
