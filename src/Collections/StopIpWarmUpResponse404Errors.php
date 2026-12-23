<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Ips\Warmup\ByIpAddress\Delete\Response404\Errors\Item;
use \TypedArray\TypedCollection;

final class StopIpWarmUpResponse404Errors extends TypedCollection
{
    protected Item $type;
}
