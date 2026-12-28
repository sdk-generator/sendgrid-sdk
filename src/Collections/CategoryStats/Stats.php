<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\CategoryStats;

use \SendGridSDK\DTOs\CategoryStats\Stats\Item;
use \TypedArray\TypedCollection;

final class Stats extends TypedCollection
{
    protected Item $type;
}
