<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\AutomationsResponse;

use \SendGridSDK\DTOs\AutomationsResponse\Results\Item;
use \TypedArray\TypedCollection;

final class Results extends TypedCollection
{
    protected Item $type;
}
