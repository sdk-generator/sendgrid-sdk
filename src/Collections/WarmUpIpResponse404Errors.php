<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Ips\Warmup\Post\Response404\Errors\Item;
use \TypedArray\TypedCollection;

final class WarmUpIpResponse404Errors extends TypedCollection
{
    protected Item $type;
}
