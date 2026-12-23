<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Marketing\Segments\BySegmentId\Get\Response404\Errors\Item;
use \TypedArray\TypedCollection;

final class GetSegmentMcSegmentsResponse404Errors extends TypedCollection
{
    protected Item $type;
}
