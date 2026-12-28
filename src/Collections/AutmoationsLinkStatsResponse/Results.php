<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\AutmoationsLinkStatsResponse;

use \SendGridSDK\DTOs\AutmoationsLinkStatsResponse\Results\Item;
use \TypedArray\TypedCollection;

final class Results extends TypedCollection
{
    protected Item $type;
}
