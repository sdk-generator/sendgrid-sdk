<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\ErrorsSegmentV2\Errors\Item;
use \TypedArray\TypedCollection;

final class ErrorsSegmentV2Errors extends TypedCollection
{
    protected Item $type;
}
