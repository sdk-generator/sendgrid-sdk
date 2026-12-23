<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\SinglesendsLinkStatsResponse\Results\Item;
use \TypedArray\TypedCollection;

final class SinglesendsLinkStatsResponseResults extends TypedCollection
{
    protected Item $type;
}
