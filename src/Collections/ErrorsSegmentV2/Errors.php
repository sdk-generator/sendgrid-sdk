<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\ErrorsSegmentV2;

use \SendGridSDK\DTOs\ErrorsSegmentV2\Errors\Item;
use \TypedArray\TypedCollection;

final class Errors extends TypedCollection
{
    protected Item $type;
}
