<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\McSegmentsErrorResponse\Errors\Item;
use \TypedArray\TypedCollection;

final class McSegmentsErrorResponseErrors extends TypedCollection
{
    protected Item $type;
}
