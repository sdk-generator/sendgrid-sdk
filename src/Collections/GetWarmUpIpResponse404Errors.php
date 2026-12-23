<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Ips\Warmup\ByIpAddress\Get\Response404\Errors\Item;
use \TypedArray\TypedCollection;

final class GetWarmUpIpResponse404Errors extends TypedCollection
{
    protected Item $type;
}
