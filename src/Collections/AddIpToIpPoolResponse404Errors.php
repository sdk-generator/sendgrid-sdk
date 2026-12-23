<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Ips\Pools\ByPoolName\Ips\Post\Response404\Errors\Item;
use \TypedArray\TypedCollection;

final class AddIpToIpPoolResponse404Errors extends TypedCollection
{
    protected Item $type;
}
