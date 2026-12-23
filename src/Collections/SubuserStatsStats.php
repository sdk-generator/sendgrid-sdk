<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\SubuserStats\Stats\Item;
use \TypedArray\TypedCollection;

final class SubuserStatsStats extends TypedCollection
{
    protected Item $type;
}
