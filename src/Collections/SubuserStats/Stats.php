<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\SubuserStats;

use \SendGridSDK\DTOs\SubuserStats\Stats\Item;
use \TypedArray\TypedCollection;

final class Stats extends TypedCollection
{
    protected Item $type;
}
