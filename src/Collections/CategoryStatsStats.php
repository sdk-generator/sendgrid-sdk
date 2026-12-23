<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\CategoryStats\Stats\Item;
use \TypedArray\TypedCollection;

final class CategoryStatsStats extends TypedCollection
{
    protected Item $type;
}
