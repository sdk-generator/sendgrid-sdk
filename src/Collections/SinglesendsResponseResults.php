<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\SinglesendsResponse\Results\Item;
use \TypedArray\TypedCollection;

final class SinglesendsResponseResults extends TypedCollection
{
    protected Item $type;
}
