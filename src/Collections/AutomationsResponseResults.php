<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\AutomationsResponse\Results\Item;
use \TypedArray\TypedCollection;

final class AutomationsResponseResults extends TypedCollection
{
    protected Item $type;
}
