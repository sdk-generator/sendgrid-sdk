<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Marketing\Segments\BySegmentId\Delete\Response404\Errors\Item;
use \TypedArray\TypedCollection;

final class DeleteSegmentMcSegmentsResponse404Errors extends TypedCollection
{
    protected Item $type;
}
