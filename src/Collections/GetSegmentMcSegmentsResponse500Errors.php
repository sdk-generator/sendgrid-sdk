<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Marketing\Segments\BySegmentId\Get\Response500\Errors\Item;
use \TypedArray\TypedCollection;

final class GetSegmentMcSegmentsResponse500Errors extends TypedCollection
{
    protected Item $type;
}
