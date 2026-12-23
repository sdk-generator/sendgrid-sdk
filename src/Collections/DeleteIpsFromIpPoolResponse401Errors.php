<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\SendIps\Pools\ByPoolid\IpsBatchDelete\Post\Response401\Errors\Item;
use \TypedArray\TypedCollection;

final class DeleteIpsFromIpPoolResponse401Errors extends TypedCollection
{
    protected Item $type;
}
