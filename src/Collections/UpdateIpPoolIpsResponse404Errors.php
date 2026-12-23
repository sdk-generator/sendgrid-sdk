<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Ips\Pools\ByPoolName\Put\Response404\Errors\Item;
use \TypedArray\TypedCollection;

final class UpdateIpPoolIpsResponse404Errors extends TypedCollection
{
    protected Item $type;
}
