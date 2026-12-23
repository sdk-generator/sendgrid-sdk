<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\AutmoationsLinkStatsResponse\Results\Item;
use \TypedArray\TypedCollection;

final class AutmoationsLinkStatsResponseResults extends TypedCollection
{
    protected Item $type;
}
