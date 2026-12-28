<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\SinglesendsResponse;

use \SendGridSDK\DTOs\SinglesendsResponse\Results\Item;
use \TypedArray\TypedCollection;

final class Results extends TypedCollection
{
    protected Item $type;
}
