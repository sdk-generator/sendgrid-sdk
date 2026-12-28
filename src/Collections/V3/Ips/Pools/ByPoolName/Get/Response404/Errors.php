<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\V3\Ips\Pools\ByPoolName\Get\Response404;

use \SendGridSDK\DTOs\V3\Ips\Pools\ByPoolName\Get\Response404\Errors\Item;
use \TypedArray\TypedCollection;

final class Errors extends TypedCollection
{
    protected Item $type;
}
