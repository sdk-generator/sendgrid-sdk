<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\SinglesendsLinkStatsResponse;

use \SendGridSDK\DTOs\SinglesendsLinkStatsResponse\Results\Item;
use \TypedArray\TypedCollection;

final class Results extends TypedCollection
{
    protected Item $type;
}
