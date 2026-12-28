<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\McSegmentsSegmentDeleteConflict;

use \SendGridSDK\DTOs\McSegmentsSegmentDeleteConflict\Errors\Item;
use \TypedArray\TypedCollection;

final class Errors extends TypedCollection
{
    protected Item $type;
}
