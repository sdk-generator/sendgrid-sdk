<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\McSegmentsErrorResponse;

use \SendGridSDK\DTOs\McSegmentsErrorResponse\Errors\Item;
use \TypedArray\TypedCollection;

final class Errors extends TypedCollection
{
    protected Item $type;
}
