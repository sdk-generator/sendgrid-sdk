<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\SendIps\Pools\ByPoolid\Delete\Response401\Errors\Item;
use \TypedArray\TypedCollection;

final class DeleteIpPoolResponse401Errors extends TypedCollection
{
    protected Item $type;
}
