<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\McSegmentsSegmentDeleteConflict\Errors\Item;
use \TypedArray\TypedCollection;

final class McSegmentsSegmentDeleteConflictErrors extends TypedCollection
{
    protected Item $type;
}
